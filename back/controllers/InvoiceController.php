<?php

/**
 * @file InvoiceController.php
 * @brief Invoice management controller
 * @author Oriane Barreau
 * 
 * @details
 * Handles invoice-related HTTP requests.
 * Manages invoice generation, retrieval, and email delivery.
 */

require_once __DIR__ . '/../Services/InvoiceService.php';
require_once __DIR__ . '/../Services/EmailService.php';
require_once __DIR__ . '/../utils/Response.php';

class InvoiceController
{
    /**
     * @var InvoiceService Invoice generation service
     */
    private $invoiceService;

    /**
     * @var EmailService Email sending service
     */
    private $emailService;

    /**
     * @brief Constructor
     */
    public function __construct()
    {
        $this->invoiceService = new InvoiceService();
        $this->emailService = new EmailService();
    }

    /**
     * @brief Create invoice for order
     * @details Generates PDF invoice and sends via email
     * 
     * Expected POST data:
     * - order_id: Order identifier
     * - quantity: Number of cards ordered
     * 
     * @return string JSON response with invoice data
     */
    public function createInvoice()
    {
        $this->checkAuth();

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $_SESSION['user_id'];

            $customerData = $this->getCustomerData($userId);

            $invoice = $this->invoiceService->generateInvoice(
                $userId,
                $data['order_id'],
                $data['quantity'],
                $customerData
            );

            $this->emailService->sendInvoiceEmail(
                $customerData['email'],
                $customerData['name'],
                $invoice['pdf_path'],
                [
                    'number' => $invoice['invoice_number'],
                    'amount' => $invoice['amount_ttc'],
                    'date' => $invoice['date']
                ]
            );

            return Response::success([
                'message' => 'Invoice generated and sent',
                'invoice' => $invoice
            ], 201);
        } catch (Exception $e) {
            error_log("Invoice creation error: " . $e->getMessage());
            return Response::error('Failed to generate invoice', 500);
        }
    }

    /**
     * @brief Get user invoices
     * @details Retrieves invoice history for authenticated user
     * 
     * @return string JSON response with invoice list
     */
    public function getMyInvoices()
    {
        $this->checkAuth();

        try {
            $userId = $_SESSION['user_id'];
            $invoices = $this->invoiceService->getUserInvoices($userId);

            return Response::success($invoices);
        } catch (Exception $e) {
            error_log("Error fetching invoices: " . $e->getMessage());
            return Response::error('Failed to fetch invoices', 500);
        }
    }

    /**
     * @brief Download invoice PDF
     * @details Serves PDF file with ownership verification
     * 
     * @param int $id Invoice ID
     */
    public function downloadInvoice($id)
    {
        $this->checkAuth();

        try {
            $invoice = $this->invoiceService->getInvoiceById($id);

            if (!$invoice || $invoice['id_user'] != $_SESSION['user_id']) {
                return Response::error('Invoice not found or unauthorized', 403);
            }

            if (!file_exists($invoice['pdf_path'])) {
                return Response::error('Invoice file not found', 404);
            }

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . basename($invoice['pdf_path']) . '"');
            readfile($invoice['pdf_path']);
            exit;
        } catch (Exception $e) {
            error_log("Invoice download error: " . $e->getMessage());
            return Response::error('Failed to download invoice', 500);
        }
    }

    /**
     * @brief Get customer data for invoice
     * @param int $userId User ID
     * @return array Customer information
     * @private
     */
    private function getCustomerData($userId)
    {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT nom, prenom, email, adresse FROM user_account WHERE id_user = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch();

        return [
            'name' => $user['prenom'] . ' ' . $user['nom'],
            'email' => $user['email'],
            'address' => $user['adresse'] ?? 'Non renseignée'
        ];
    }

    /**
     * @brief Check authentication
     * @private
     */
    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Authentication required'
            ]);
            exit;
        }
    }
}
