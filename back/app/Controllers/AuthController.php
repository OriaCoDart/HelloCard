<?php
class AuthController
{

    public function showLogin()
    {
        require_once __DIR__ . '/../../config/app.php';

        // Afficher erreurs de session
        $error = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);

        echo "<h2>HelloCard Admin Login</h2>";
        if ($error) echo "<p style='color:red'>$error</p>";
        echo "<form method='POST' action='/back/public/index.php?route=auth/login'>";
        echo "<p><label>Email:</label><br>";
        echo "<input type='email' name='email' required style='padding:5px;width:200px;'></p>";
        echo "<p><label>Password:</label><br>";
        echo "<input type='password' name='password' required style='padding:5px;width:200px;'></p>";
        echo "<p><input type='submit' value='Login' style='padding:8px 15px;'></p>";
        echo "</form>";
    }

    public function processLogin()
    {
        require_once __DIR__ . '/../Services/Database.php';

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = 'Email et mot de passe requis';
            header('Location: /back/public/index.php?route=admin/login');
            return;
        }

        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("SELECT id_user, email, password FROM user_account WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $password === $user['password']) {
                $_SESSION['admin_id'] = $user['id_user'];
                $_SESSION['admin_email'] = $user['email'];
                header('Location: /back/public/index.php?route=admin/dashboard');
            } else {
                $_SESSION['login_error'] = 'Email ou mot de passe incorrect';
                header('Location: /back/public/index.php?route=admin/login');
            }
        } catch (Exception $e) {
            $_SESSION['login_error'] = 'Erreur de connexion';
            header('Location: /back/public/index.php?route=admin/login');
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: /back/public/index.php?route=admin/login');
    }

    private function isLoggedIn()
    {
        return isset($_SESSION['admin_id']);
    }

    public function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /back/public/index.php?route=admin/login');
            exit;
        }
    }
}
