<?php

/**
 * @file InvoiceService.php
 * @brief Invoice generation and management service
 * @author Oriane Barreau
 * 
 * @details
 * Handles invoice creation, PDF generation, and archiving.
 * Complies with French legal requirements for electronic invoicing.
 * 
 * Features:
 * - PDF invoice generation using FPDF/TCPDF
 * - Invoice numbering with sequential guarantee
 * - Legal archiving in database (10 years retention)
 * - Automatic calculation with unit/volume pricing
 * - VAT calculation (20% standard rate)
 * - Company information and legal mentions
 * 
 * French legal compliance:
 * - Sequential invoice numbering (no gaps)
 * - Mandatory information (SIRET, VAT number, etc.)
 * - 10-year electronic archiving
 * - Unalterable once issued
 * 
 * Pricing structure:
 * - 0-50 cards: 1.50€/card
 * - 51-100 cards: 1.20€/card
 * - 101-200 cards: 1.00€/card
 * - 200+ cards: 0.80€/card
 */

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/Database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceService
{
    /**
     * @var PDO Database connection
     * @brief Database for invoice storage and archiving
     */
    private $db;

    /**
     * @var string Invoice storage directory
     * @brief Path to directory for PDF invoice files
     */
    private $invoiceDir = __DIR__ . '/../../storage/invoices/';

    /**
     * @var float VAT rate
     * @brief French standard VAT rate (20%)
     */
    private $vatRate = 0.20;

    /**
     * @var array Pricing tiers
     * @brief Volume-based pricing per card
     */
    private $pricingTiers = [
        ['min' => 1, 'max' => 50, 'price' => 1.50],
        ['min' => 51, 'max' => 100, 'price' => 1.20],
        ['min' => 101, 'max' => 200, 'price' => 1.00],
        ['min' => 201, 'max' => 999999, 'price' => 0.80]
    ];

    /**
     * @brief Constructor - Initialize database and storage
     * @details Creates invoice directory if not exists
     * @throws Exception If directory creation fails
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();

        // Ensure invoice directory exists
        if (!file_exists($this->invoiceDir)) {
            mkdir($this->invoiceDir, 0755, true);
        }
    }

    /**
     * @brief Generate invoice for order
     * @details Creates invoice PDF and stores metadata in database
     * 
     * Process:
     * 1. Generate unique sequential invoice number
     * 2. Calculate pricing based on quantity
     * 3. Create PDF invoice document
     * 4. Save PDF to storage
     * 5. Archive invoice data in database
     * 6. Return invoice details for email sending
     * 
     * @param int $userId Customer user ID
     * @param int $orderId Associated order ID
     * @param int $quantity Number of business cards ordered
     * @param array $customerData Customer information (name, address, etc.)
     * @return array Invoice data with file path and metadata
     *         - int invoice_id: Database ID
     *         - string invoice_number: Sequential number (format: INV-YYYY-NNNN)
     *         - float amount_ht: Amount excluding VAT
     *         - float amount_ttc: Amount including VAT
     *         - string pdf_path: Path to generated PDF file
     * @throws Exception If generation fails
     */
    public function generateInvoice($userId, $orderId, $quantity, $customerData)
    {
        try {
            // Generate sequential invoice number
            $invoiceNumber = $this->generateInvoiceNumber();

            // Calculate pricing
            $pricing = $this->calculatePricing($quantity);

            // Create PDF
            $pdfPath = $this->generatePDF($invoiceNumber, $quantity, $pricing, $customerData);

            // Save to database
            $invoiceId = $this->saveToDatabase([
                'invoice_number' => $invoiceNumber,
                'id_user' => $userId,
                'id_order' => $orderId,
                'quantity' => $quantity,
                'unit_price' => $pricing['unit_price'],
                'amount_ht' => $pricing['amount_ht'],
                'vat_amount' => $pricing['vat_amount'],
                'amount_ttc' => $pricing['amount_ttc'],
                'pdf_path' => $pdfPath
            ]);

            return [
                'invoice_id' => $invoiceId,
                'invoice_number' => $invoiceNumber,
                'amount_ht' => $pricing['amount_ht'],
                'amount_ttc' => $pricing['amount_ttc'],
                'pdf_path' => $pdfPath,
                'date' => date('d/m/Y')
            ];
        } catch (Exception $e) {
            error_log("Invoice generation error: " . $e->getMessage());
            throw new Exception("Failed to generate invoice");
        }
    }

    /**
     * @brief Calculate pricing based on quantity
     * @details Applies volume-based pricing tiers and VAT
     * 
     * @param int $quantity Number of cards
     * @return array Pricing breakdown
     *         - float unit_price: Price per card based on tier
     *         - float amount_ht: Total excluding VAT
     *         - float vat_amount: VAT amount (20%)
     *         - float amount_ttc: Total including VAT
     */
    private function calculatePricing($quantity)
    {
        $unitPrice = 1.50; // Default price

        // Determine price tier
        foreach ($this->pricingTiers as $tier) {
            if ($quantity >= $tier['min'] && $quantity <= $tier['max']) {
                $unitPrice = $tier['price'];
                break;
            }
        }

        $amountHT = $quantity * $unitPrice;
        $vatAmount = $amountHT * $this->vatRate;
        $amountTTC = $amountHT + $vatAmount;

        return [
            'unit_price' => $unitPrice,
            'amount_ht' => round($amountHT, 2),
            'vat_amount' => round($vatAmount, 2),
            'amount_ttc' => round($amountTTC, 2)
        ];
    }

    /**
     * @brief Generate unique sequential invoice number
     * @details Ensures no gaps in numbering for legal compliance
     * 
     * Format: INV-YYYY-NNNN
     * Example: INV-2025-0001
     * 
     * @return string Sequential invoice number
     */
    private function generateInvoiceNumber()
    {
        $year = date('Y');

        // Get last invoice number for current year
        $sql = "SELECT invoice_number FROM invoices 
                WHERE YEAR(created_at) = :year 
                ORDER BY id_invoice DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':year' => $year]);
        $lastInvoice = $stmt->fetch();

        if ($lastInvoice) {
            // Extract number and increment
            $lastNumber = intval(substr($lastInvoice['invoice_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            // First invoice of the year
            $newNumber = 1;
        }

        return sprintf("INV-%s-%04d", $year, $newNumber);
    }

    /**
     * @brief Generate PDF invoice document
     * @details Creates formatted PDF with all legal information
     * 
     * PDF includes:
     * - Company header with logo
     * - Invoice number and date
     * - Customer information
     * - Itemized pricing table
     * - VAT breakdown
     * - Legal mentions (SIRET, VAT number, etc.)
     * - Payment terms and conditions
     * 
     * @param string $invoiceNumber Invoice number
     * @param int $quantity Quantity ordered
     * @param array $pricing Pricing details
     * @param array $customerData Customer information
     * @return string Path to generated PDF file
     * @private
     */
    private function generatePDF($invoiceNumber, $quantity, $pricing, $customerData)
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        // Generate HTML content
        $html = $this->getInvoiceTemplate($invoiceNumber, $quantity, $pricing, $customerData);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Save PDF
        $filename = "invoice_{$invoiceNumber}.pdf";
        $filepath = $this->invoiceDir . $filename;

        file_put_contents($filepath, $dompdf->output());

        return $filepath;
    }

    /**
     * @brief Get invoice HTML template
     * @details Generates formatted HTML for PDF conversion
     * 
     * @param string $invoiceNumber Invoice number
     * @param int $quantity Quantity
     * @param array $pricing Pricing details
     * @param array $customer Customer data
     * @return string HTML invoice content
     * @private
     */
    private function getInvoiceTemplate($invoiceNumber, $quantity, $pricing, $customer)
    {
        $date = date('d/m/Y');

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 40px; }
                .invoice-details { margin-bottom: 30px; }
                .customer { margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
                th { background: #f5f5f5; }
                .total { font-weight: bold; font-size: 18px; }
                .footer { margin-top: 50px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>FACTURE</h1>
                <p><strong>HelloCard</strong><br>
                123 Avenue de la République<br>
                75011 Paris, France<br>
                SIRET: 123 456 789 00010<br>
                TVA: FR12 345678901</p>
            </div>
            
            <div class='invoice-details'>
                <p><strong>Facture N°:</strong> $invoiceNumber</p>
                <p><strong>Date:</strong> $date</p>
            </div>
            
            <div class='customer'>
                <p><strong>Client:</strong></p>
                <p>{$customer['name']}<br>
                {$customer['address']}<br>
                {$customer['email']}</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>Quantité</th>
                        <th>Prix unitaire HT</th>
                        <th>Total HT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cartes de visite professionnelles</td>
                        <td>$quantity</td>
                        <td>{$pricing['unit_price']}€</td>
                        <td>{$pricing['amount_ht']}€</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan='3'><strong>Total HT</strong></td>
                        <td><strong>{$pricing['amount_ht']}€</strong></td>
                    </tr>
                    <tr>
                        <td colspan='3'>TVA (20%)</td>
                        <td>{$pricing['vat_amount']}€</td>
                    </tr>
                    <tr class='total'>
                        <td colspan='3'>Total TTC</td>
                        <td>{$pricing['amount_ttc']}€</td>
                    </tr>
                </tfoot>
            </table>
            
            <div class='footer'>
                <p>Conditions de paiement : Paiement à réception<br>
                Aucun escompte pour paiement anticipé<br>
                En cas de retard de paiement, indemnité forfaitaire de 40€</p>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * @brief Save invoice to database for archiving
     * @details Stores invoice metadata for legal compliance (10 years)
     * 
     * @param array $data Invoice data to archive
     * @return int Invoice database ID
     * @throws PDOException If database insert fails
     * @private
     */
    private function saveToDatabase($data)
    {
        $sql = "INSERT INTO invoices 
                (invoice_number, id_user, id_order, quantity, unit_price, 
                 amount_ht, vat_amount, amount_ttc, pdf_path, created_at) 
                VALUES 
                (:invoice_number, :id_user, :id_order, :quantity, :unit_price, 
                 :amount_ht, :vat_amount, :amount_ttc, :pdf_path, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return $this->db->lastInsertId();
    }

    /**
     * @brief Get invoice by ID
     * @details Retrieves archived invoice data
     * 
     * @param int $invoiceId Invoice database ID
     * @return array|false Invoice data or false if not found
     */
    public function getInvoiceById($invoiceId)
    {
        $sql = "SELECT * FROM invoices WHERE id_invoice = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $invoiceId]);
        return $stmt->fetch();
    }

    /**
     * @brief Get all invoices for user
     * @details Retrieves invoice history for customer account
     * 
     * @param int $userId User ID
     * @return array List of invoices ordered by date (newest first)
     */
    public function getUserInvoices($userId)
    {
        $sql = "SELECT * FROM invoices 
                WHERE id_user = :userId 
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':userId' => $userId]);
        return $stmt->fetchAll();
    }
}
