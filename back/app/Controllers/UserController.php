<?php

/**
 * @file UserController.php
 * @brief User management controller
 */

class UserController
{

    public function index()
    {
        require_once __DIR__ . '/AuthController.php';
        $auth = new AuthController();
        $auth->requireAuth();

        require_once __DIR__ . '/../Models/User.php';
        $userModel = new User();
        $users = $userModel->getAll();
        $stats = $userModel->getStats();

        $content = "
        <div class='d-flex justify-content-between align-items-center mb-4'>
            <h2>Gestion des Utilisateurs</h2>
            <a href='/back/public/index.php?route=admin/dashboard' class='btn btn-secondary'>← Dashboard</a>
        </div>
        
        <div class='row mb-4'>
            <div class='col-md-4'>
                <div class='card bg-info text-white'>
                    <div class='card-body text-center'>
                        <h5>Total Utilisateurs</h5>
                        <h2>{$stats['total']}</h2>
                    </div>
                </div>
            </div>
            <div class='col-md-4'>
                <div class='card bg-warning text-white'>
                    <div class='card-body text-center'>
                        <h5>Clients</h5>
                        <h2>{$stats['users']}</h2>
                    </div>
                </div>
            </div>
            <div class='col-md-4'>
                <div class='card bg-danger text-white'>
                    <div class='card-body text-center'>
                        <h5>Administrateurs</h5>
                        <h2>{$stats['admins']}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class='card'>
            <div class='card-header'>
                <h5 class='mb-0'>Liste des utilisateurs</h5>
            </div>
            <div class='card-body'>
                <div class='table-responsive'>
                    <table class='table table-striped'>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>";

        foreach ($users as $user) {
            $content .= "<tr>
                <td>{$user['id_user']}</td>
                <td>" . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "</td>
                <td>" . htmlspecialchars($user['email']) . "</td>
                <td><span class='badge bg-secondary'>" . htmlspecialchars($user['role_name']) . "</span></td>
                <td>" . date('d/m/Y', strtotime($user['date_created_at'])) . "</td>
                <td>
                    <a href='/back/public/index.php?route=admin/users/delete&id={$user['id_user']}' 
                       class='btn btn-sm btn-danger' 
                       onclick='return confirm(\"Anonymiser cet utilisateur (RGPD)?\")'>
                       Supprimer (RGPD)
                    </a>
                </td>
            </tr>";
        }

        $content .= "</tbody></table></div></div></div>";

        $title = "Gestion Utilisateurs";
        include __DIR__ . '/../Views/layout.php';
    }

    public function delete()
    {
        require_once __DIR__ . '/AuthController.php';
        $auth = new AuthController();
        $auth->requireAuth();

        $id = $_GET['id'] ?? 0;
        if ($id) {
            require_once __DIR__ . '/../Models/User.php';
            $userModel = new User();
            $userModel->anonymize($id);
        }

        header('Location: /back/public/index.php?route=admin/users');
    }
}
