<?php
class OrderController
{

    public function index()
    {
        require_once __DIR__ . '/AuthController.php';
        $auth = new AuthController();
        $auth->requireAuth();

        require_once __DIR__ . '/../Services/Database.php';
        $pdo = Database::getConnection();

        $stmt = $pdo->query("
            SELECT o.*, u.first_name, u.last_name, u.email, bc.card_name
            FROM orders o
            JOIN user_account u ON o.id_user = u.id_user  
            JOIN business_card bc ON o.card_id = bc.card_id
            ORDER BY o.order_id DESC
        ");
        $orders = $stmt->fetchAll();

        $content = "
        <div class='d-flex justify-content-between align-items-center mb-4'>
            <h2>Gestion des Commandes</h2>
            <a href='/back/public/index.php?route=admin/dashboard' class='btn btn-secondary'>← Dashboard</a>
        </div>
        
        <div class='card'>
            <div class='card-body'>
                <div class='table-responsive'>
                    <table class='table table-striped'>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>";

        foreach ($orders as $order) {
            $statusBadge = $order['status'] === 'paid' ? 'bg-success' : 'bg-warning';
            $content .= "<tr>
                <td>{$order['order_id']}</td>
                <td>{$order['first_name']} {$order['last_name']}</td>
                <td>{$order['card_name']}</td>
                <td>{$order['quantity']}</td>
                <td>" . number_format($order['price_ht'], 2) . " €</td>
                <td><span class='badge $statusBadge'>{$order['status']}</span></td>
                <td>";

            if ($order['status'] !== 'paid') {
                $content .= "<a href='/back/public/index.php?route=admin/orders/invoice&id={$order['order_id']}' 
                           class='btn btn-sm btn-success' 
                           onclick='return confirm(\"Générer la facture et marquer comme payé?\")'>
                           Facturer
                        </a>";
            } else {
                $content .= "<span class='text-success'>✓ Facturé</span>";
            }

            $content .= "</td></tr>";
        }

        $content .= "</tbody></table></div></div></div>";

        $title = "Gestion Commandes";
        include __DIR__ . '/../Views/layout.php';
    }

    public function generateInvoice()
    {
        require_once __DIR__ . '/AuthController.php';
        $auth = new AuthController();
        $auth->requireAuth();

        $orderId = $_GET['id'] ?? 0;
        if ($orderId) {
            require_once __DIR__ . '/../Services/InvoiceService.php';
            $invoiceService = new InvoiceService();

            if ($invoiceService->processInvoice($orderId)) {
                $_SESSION['success'] = 'Facture générée et envoyée avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la génération de la facture';
            }
        }

        header('Location: /back/public/index.php?route=admin/orders');
    }
}
