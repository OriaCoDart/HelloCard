<?php
// ======================================================
// Main entry point for HelloCard admin interface
// Routes all requests to appropriate controllers
// ======================================================

session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Get the request URI and clean it
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Check for route parameter
$route = $_GET['route'] ?? '';
if ($route) {
    $path = $route;
} else {
    // Clean path from URI
    $path = str_replace(['/back/public/', '/public/', '/back/'], '', $path);
    $path = trim($path, '/');
}

echo "Original URI: $uri<br>";
echo "Route parameter: '$route'<br>";
echo "Final path: '$path'<br>";


// Basic routing with controllers
switch ($path) {
    case '':
    case 'index.php':
    case 'admin':
    case 'admin/login':
        require_once __DIR__ . '/../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->showLogin();
        break;

    case 'auth/login':
        require_once __DIR__ . '/../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->processLogin();
        break;

    case 'auth/logout':
        require_once __DIR__ . '/../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'admin/dashboard':
        require_once __DIR__ . '/../app/Controllers/AdminController.php';
        $controller = new AdminController();
        $controller->dashboard();
        break;

    case 'admin/users':
        require_once __DIR__ . '/../app/Controllers/UserController.php';
        $controller = new UserController();
        $controller->index();
        break;

    case 'admin/users/delete':
        require_once __DIR__ . '/../app/Controllers/UserController.php';
        $controller = new UserController();
        $controller->delete();
        break;

    case 'admin/orders':
        require_once __DIR__ . '/../app/Controllers/OrderController.php';
        $controller = new OrderController();
        $controller->index();
        break;

    case 'admin/orders/invoice':
        require_once __DIR__ . '/../app/Controllers/OrderController.php';
        $controller = new OrderController();
        $controller->generateInvoice();
        break;

    case 'admin/invoices':
        echo "
        <div class='container mt-5'>
            <h1>Gestion des Factures</h1>
            <p>Fonctionnalité en cours de développement</p>
            <a href='/back/public/index.php?route=admin/dashboard' class='btn btn-secondary'>← Retour Dashboard</a>
        </div>";
        break;

    default:
        http_response_code(404);
        echo "<h2>404 - Route '$path' not found</h2>";
        break;
}
