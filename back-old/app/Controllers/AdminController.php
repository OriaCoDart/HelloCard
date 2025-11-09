<?php
class AdminController
{
    public function dashboard()
    {
        require_once __DIR__ . '/AuthController.php';
        $auth = new AuthController();
        $auth->requireAuth();

        require_once __DIR__ . '/../Services/Database.php';
        $pdo = Database::getConnection();

        $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM user_account");
        $userCount = $stmt->fetch()['total_users'];

        $stmt = $pdo->query("SELECT COUNT(*) as total_cards FROM business_card");
        $cardCount = $stmt->fetch()['total_cards'];

        $content = "
    <div class='row'>
        <div class='col-md-3'>
            <div class='card bg-primary text-white'>
                <div class='card-body'>
                    <h5>Utilisateurs</h5>
                    <h2>$userCount</h2>
                </div>
            </div>
        </div>
        <div class='col-md-3'>
            <div class='card bg-success text-white'>
                <div class='card-body'>
                    <h5>Cartes créées</h5>
                    <h2>$cardCount</h2>
                </div>
            </div>
        </div>
    </div>
    <div class='row mt-4'>
        <div class='col-md-12'>
            <div class='card'>
                <div class='card-header'><h5>Menu Administration</h5></div>
                <div class='card-body'>
                    <a href='/back/public/index.php?route=admin/users' class='btn btn-outline-primary me-2'>Gestion Utilisateurs</a>
                    <a href='/back/public/index.php?route=admin/orders' class='btn btn-outline-success me-2'>Gestion Commandes</a>
                    <a href='/back/public/index.php?route=admin/invoices' class='btn btn-outline-info'>Gestion Factures</a>
                </div>
            </div>
        </div>
    </div>";

        $title = "Dashboard Admin";
        include __DIR__ . '/../Views/layout.php';
    }
}
