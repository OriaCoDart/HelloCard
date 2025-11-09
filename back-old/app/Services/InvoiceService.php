<?php

/**
 * @file InvoiceService.php
 * @brief Invoice generation service with PDF export
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class InvoiceService
{
    private $pdo;

    public function __construct()
    {
        require_once __DIR__ . '/Database.php';
        $this->pdo = Database::getConnection();
    }

    /**
     * @brief Generate invoice PDF and send email
     * @param int $orderId Order ID to invoice
     * @return bool Success status
     */
    public function processInvoice($orderId)
    {
        // Generate invoice number
        $invoiceNumber = $this->generateInvoiceNumber();

        // Get order data
        $stmt = $this->pdo->prepare("
            SELECT o.*, u.first_name, u.last_name, u.email, 
                   bc.card_name, bc.price_ht
            FROM orders o
            JOIN user_account u ON o.id_user = u.id_user
            JOIN business_card bc ON o.card_id = bc.card_id
            WHERE o.order_id = ?
        ");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) return false;

        // Calculate totals
        $totalHT = $order['price_ht'] * $order['quantity'];
        $totalTTC = $totalHT * 1.20; // 20% TVA

        // Generate PDF
        $pdfContent = $this->generatePdfContent($invoiceNumber, $order, $totalHT, $totalTTC);
        $pdfPath = $this->savePdf($invoiceNumber, $pdfContent);

        // Save invoice to database
        $this->saveInvoice($invoiceNumber, $orderId, $totalTTC, $pdfPath);

        // Send email
        $this->sendInvoiceEmail($order, $invoiceNumber, $pdfPath);

        // Update order status
        $stmt = $this->pdo->prepare("UPDATE orders SET status = 'paid' WHERE order_id = ?");
        $stmt->execute([$orderId]);

        return true;
    }

    private function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');

        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM invoices 
            WHERE invoice_number LIKE ?
        ");
        $stmt->execute(["INV-$year$month-%"]);
        $count = $stmt->fetch()['count'] + 1;

        return sprintf("INV-%s%s-%04d", $year, $month, $count);
    }

    private function generatePdfContent($invoiceNumber, $order, $totalHT, $totalTTC)
    {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 30px; }
                .invoice-info { margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .total { font-weight: bold; background-color: #e8f4fd; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>FACTURE</h1>
                <h2>HelloCard</h2>
            </div>
            
            <div class='invoice-info'>
                <p><strong>Numéro:</strong> $invoiceNumber</p>
                <p><strong>Date:</strong> " . date('d/m/Y') . "</p>
                <p><strong>Client:</strong> {$order['first_name']} {$order['last_name']}</p>
                <p><strong>Email:</strong> {$order['email']}</p>
            </div>
            
            <table>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire HT</th>
                    <th>Total HT</th>
                </tr>
                <tr>
                    <td>{$order['card_name']}</td>
                    <td>{$order['quantity']}</td>
                    <td>" . number_format($order['price_ht'], 2) . " €</td>
                    <td>" . number_format($totalHT, 2) . " €</td>
                </tr>
                <tr class='total'>
                    <td colspan='3'>Total HT</td>
                    <td>" . number_format($totalHT, 2) . " €</td>
                </tr>
                <tr class='total'>
                    <td colspan='3'>TVA (20%)</td>
                    <td>" . number_format($totalTTC - $totalHT, 2) . " €</td>
                </tr>
                <tr class='total'>
                    <td colspan='3'>Total TTC</td>
                    <td>" . number_format($totalTTC, 2) . " €</td>
                </tr>
            </table>
        </body>
        </html>";
    }

    private function savePdf($invoiceNumber, $content)
    {
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($content);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfPath = __DIR__ . "/../../storage/invoices/$invoiceNumber.pdf";

        // Create directory if not exists
        if (!is_dir(dirname($pdfPath))) {
            mkdir(dirname($pdfPath), 0755, true);
        }

        file_put_contents($pdfPath, $dompdf->output());
        return $pdfPath;
    }

    private function saveInvoice($invoiceNumber, $orderId, $amount, $pdfPath)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO invoices (invoice_number, amount_ht, created_at, order_id) 
            VALUES (?, ?, NOW(), ?)
        ");
        $stmt->execute([$invoiceNumber, $amount, $orderId]);
    }

    private function sendInvoiceEmail($order, $invoiceNumber, $pdfPath)
    {
        require_once __DIR__ . '/../../vendor/autoload.php';
        require_once __DIR__ . '/../../config/mail.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $mail_host;
            $mail->SMTPAuth = true;
            $mail->Username = $mail_username;
            $mail->Password = $mail_password;
            $mail->SMTPSecure = $mail_smtp_secure;
            $mail->Port = $mail_port;

            $mail->setFrom($mail_from, $mail_from_name);
            $mail->addAddress($order['email']);
            $mail->addAttachment($pdfPath);

            $mail->isHTML(true);
            $mail->Subject = "Facture HelloCard - $invoiceNumber";
            $mail->Body = "
                <h2>Votre facture HelloCard</h2>
                <p>Bonjour {$order['first_name']},</p>
                <p>Veuillez trouver en pièce jointe votre facture $invoiceNumber.</p>
                <p>Merci pour votre commande !</p>
                <p>L'équipe HelloCard</p>
            ";

            $mail->send();

            // Log email
            $stmt = $this->pdo->prepare("
                INSERT INTO sent_email (user_id, subject, body, date_sent) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$order['id_user'], $mail->Subject, $mail->Body]);
        } catch (Exception $e) {
            error_log("Email failed: " . $e->getMessage());
        }
    }
}
