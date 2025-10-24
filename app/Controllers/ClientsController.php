<?php
// app/Controllers/ClientsController.php for admin to manage clients
require_once __DIR__ . '/../../config/config.php';

class ClientsController {
    public static function index() {
        session_start();
        if (empty($_SESSION['admin'])) {
            header('Location: index.php?page=admin-login');
            exit;
    }
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Create client
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'create') {
            $nom = $mysqli->real_escape_string($_POST['nom']);
            $email = $mysqli->real_escape_string($_POST['email']);
            $mdp = $_POST['password'];
            $pw_hash = password_hash($mdp, PASSWORD_DEFAULT);
            $mysqli->query("INSERT INTO clients (nom, email, mot_de_passe, actif) VALUES ('$nom', '$email', '$pw_hash', 1)");
            header("Location: index.php?page=clients");
            exit;
        }

        // Toggle activation
        if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['client_id'])) {
            $client_id = (int)$_GET['client_id'];
            $mysqli->query("UPDATE clients SET actif = 1 - actif WHERE id = $client_id");
            header('Location: index.php?page=clients');
            exit;
        }

        // List clients
        $result = $mysqli->query("SELECT * FROM clients");
        $clients = [];
        while ($row = $result->fetch_assoc()) $clients[] = $row;

        require __DIR__ . '/../../views/admin_clients.php';
    }
}
