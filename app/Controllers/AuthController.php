<?php
// app/Controllers/AuthController.php
require_once __DIR__ . '/../Models/ClientModel.php';
require_once __DIR__ . '/../Models/AdminModel.php';
require_once __DIR__ . '/../../config/config.php';

class AuthController {
    public static function livreurLogin() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        $stmt = $mysqli->prepare("SELECT * FROM livreurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $livreurRow = $result->fetch_assoc();

        if ($livreurRow && password_verify($password, $livreurRow['mot_de_passe'])) {
            session_start();
            $_SESSION['livreur'] = $livreurRow; // STORE THE WHOLE USER ARRAY
            header('Location: index.php?page=livreur-dashboard');
            exit;
        } else {
            // Show error message!
        }
    }
    require __DIR__ . '/../../views/login_livreur.php';
}

    public static function login() {
        session_start();
        $erreur = ""; // Always start empty

        // Determine login type
        $role = $_POST['role'] ?? ($_GET['role'] ?? 'client');
        $email = trim($_POST['login'] ?? $_POST['email'] ?? '');
        $mdp   = trim($_POST['mdp']   ?? $_POST['password'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

            if ($role === 'admin') {
                $admin = AdminModel::findByEmail($mysqli, $email);
                if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
                    $_SESSION['admin'] = $admin['email'];
                    header('Location: index.php?page=admin-dashboard');
                    exit;
                } else {
                    $erreur = "Identifiants admin incorrects.";
                }
            } else {
                // CLIENT: only active users can log in!
                $stmt = $mysqli->prepare("SELECT * FROM clients WHERE email = ? AND actif = 1");
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $client = $stmt->get_result()->fetch_assoc();

                if ($client && password_verify($mdp, $client['mot_de_passe'])) {
                    $_SESSION['client'] = $client['email'];
                    header('Location: index.php?page=client-dashboard');
                    exit;
                } else {
                    $erreur = "Identifiants client incorrects ou compte désactivé.";
                }
            }
        }
        if ($role === 'admin') {
            require __DIR__ . '/../../views/login_admin.php';
        } else {
            require __DIR__ . '/../../views/login_client.php';
        }
    }
    public static function logout() {
    session_start();
    // Unset all session variables
    $_SESSION = [];
    // Destroy the session cookie if exists
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    // Finally, destroy the session
    session_destroy();
    // Redirect to login (client by default)
    header('Location: index.php?page=login');
    exit;
}

}
?>
