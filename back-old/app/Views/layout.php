<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'HelloCard Admin' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/back/public/index.php?route=admin/dashboard">HelloCard Admin</a>
            <?php if (isset($_SESSION['admin_email'])): ?>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3">Connecté: <?= $_SESSION['admin_email'] ?></span>
                    <a class="nav-link" href="/back/public/index.php?route=auth/logout">Déconnexion</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4">
        <?= $content ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>