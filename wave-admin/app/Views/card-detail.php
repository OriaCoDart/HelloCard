<?php
/**
 * @file card-detail.php
 * @brief View for displaying single business card details
 * @author HelloCard Team
 */

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php?route=login');
    exit;
}

// Check if card data exists
if (!isset($card)) {
    header('Location: index.php?route=cards');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Carte - HelloCard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?route=dashboard">
                <i class="bi bi-card-heading"></i> HelloCard Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=users">Utilisateurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?route=cards">Cartes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=orders">Commandes</a>
                    </li>
                </ul>
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>
                </span>
                <a href="index.php?route=logout" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?route=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php?route=cards">Cartes</a></li>
                <li class="breadcrumb-item active">Détails carte #<?= htmlspecialchars($card['id_card']) ?></li>
            </ol>
        </nav>

        <!-- Card Details -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-card-text"></i> <?= htmlspecialchars($card['card_name']) ?></h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Card Info -->
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2 mb-3">Informations de la carte</h5>
                        
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 40%;">Nom sur la carte :</th>
                                <td><strong><?= htmlspecialchars($card['card_name']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Titre/Fonction :</th>
                                <td><?= htmlspecialchars($card['card_title'] ?? 'Non spécifié') ?></td>
                            </tr>
                            <tr>
                                <th>Entreprise :</th>
                                <td><?= htmlspecialchars($card['card_company'] ?? 'Non spécifié') ?></td>
                            </tr>
                            <tr>
                                <th>Email :</th>
                                <td><?= htmlspecialchars($card['card_email'] ?? 'Non spécifié') ?></td>
                            </tr>
                            <tr>
                                <th>Téléphone :</th>
                                <td><?= htmlspecialchars($card['card_phone'] ?? 'Non spécifié') ?></td>
                            </tr>
                            <tr>
                                <th>Site web :</th>
                                <td><?= $card['card_website'] ? '<a href="' . htmlspecialchars($card['card_website']) . '" target="_blank">' . htmlspecialchars($card['card_website']) . '</a>' : 'Non spécifié' ?></td>
                            </tr>
                        </table>

                        <h5 class="border-bottom pb-2 mb-3 mt-4">Design</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 40%;">Template :</th>
                                <td><span class="badge bg-info"><?= htmlspecialchars($card['template_name'] ?? 'N/A') ?></span></td>
                            </tr>
                            <tr>
                                <th>Police :</th>
                                <td><?= htmlspecialchars($card['font'] ?? 'Arial') ?></td>
                            </tr>
                            <tr>
                                <th>Couleur texte :</th>
                                <td>
                                    <span style="display: inline-block; width: 20px; height: 20px; background-color: <?= htmlspecialchars($card['text_color'] ?? '#000000') ?>; border: 1px solid #ccc;"></span>
                                    <?= htmlspecialchars($card['text_color'] ?? '#000000') ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Couleur fond :</th>
                                <td>
                                    <span style="display: inline-block; width: 20px; height: 20px; background-color: <?= htmlspecialchars($card['background_color'] ?? '#FFFFFF') ?>; border: 1px solid #ccc;"></span>
                                    <?= htmlspecialchars($card['background_color'] ?? '#FFFFFF') ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Orientation :</th>
                                <td><?= htmlspecialchars($card['layout'] ?? 'horizontal') === 'horizontal' ? 'Horizontale' : 'Verticale' ?></td>
                            </tr>
                        </table>
                    </div>

                    <!-- Right Column: User & Stats -->
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2 mb-3">Propriétaire</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 40%;">Utilisateur :</th>
                                <td>
                                    <strong><?= htmlspecialchars($card['user_name'] ?? 'N/A') ?></strong>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($card['user_email'] ?? '') ?></small>
                                </td>
                            </tr>
                        </table>

                        <h5 class="border-bottom pb-2 mb-3 mt-4">Statistiques</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 40%;">Statut :</th>
                                <td>
                                    <?php if ($card['status'] === 'saved'): ?>
                                        <span class="badge bg-success">Enregistrée</span>
                                    <?php elseif ($card['status'] === 'draft'): ?>
                                        <span class="badge bg-secondary">Brouillon</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Commandée</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Prix HT :</th>
                                <td><?= number_format($card['price_ht'] ?? 0, 2, ',', ' ') ?> €</td>
                            </tr>
                            <tr>
                                <th>Vues :</th>
                                <td><i class="bi bi-eye"></i> <?= htmlspecialchars($card['view_count'] ?? 0) ?></td>
                            </tr>
                            <tr>
                                <th>Téléchargements :</th>
                                <td><i class="bi bi-download"></i> <?= htmlspecialchars($card['download_count'] ?? 0) ?></td>
                            </tr>
                            <tr>
                                <th>Date création :</th>
                                <td><?= !empty($card['created_at']) ? date('d/m/Y à H:i', strtotime($card['created_at'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <th>Dernière modification :</th>
                                <td><?= !empty($card['updated_at']) ? date('d/m/Y à H:i', strtotime($card['updated_at'])) : 'N/A' ?></td>
                            </tr>
                        </table>

                        <?php if (!empty($card['logo_path'])): ?>
                            <h5 class="border-bottom pb-2 mb-3 mt-4">Logo</h5>
                            <p class="text-muted"><i class="bi bi-image"></i> Logo personnalisé présent</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <hr>
                        <a href="index.php?route=cards" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour à la liste
                        </a>
                        <button class="btn btn-danger float-end" onclick="confirmDelete(<?= $card['id_card'] ?>, '<?= htmlspecialchars($card['card_name']) ?>')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(cardId, cardName) {
            if (confirm('Voulez-vous vraiment supprimer la carte "' + cardName + '" ?\n\nCette action est irréversible.')) {
                window.location.href = 'index.php?route=cards&action=delete&id=' + cardId;
            }
        }
    </script>
</body>
</html>
