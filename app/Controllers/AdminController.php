<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../Models/ColisModel.php';

class AdminController {
    public static function dashboard() {
        session_start();
        if (empty($_SESSION['admin'])) {
            header('Location: index.php?page=admin-login');
            exit;
    }
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        $sql = "SELECT c.*, cl.nom,
    (SELECT event_type FROM colis_events WHERE colis_id=c.id ORDER BY event_time DESC LIMIT 1) as status
    FROM colis c
    LEFT JOIN clients cl ON cl.id = c.cree_par
    ORDER BY c.date_creation DESC";


        $result = $mysqli->query($sql);
        $colis_list = [];
        while ($row = $result->fetch_assoc()) $colis_list[] = $row;

        require __DIR__ . '/../../views/admin_dashboard.php';
    }
    public static function addLivreur()
{
    session_start();
    if (empty($_SESSION['admin'])) {
        header('Location: index.php?page=admin-login');
        exit;
    }

    $message = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $ville_id = trim($_POST['ville_id'] ?? '');
        $mdp = $_POST['password'];

        // Hash password for security
        $pw_hash = password_hash($mdp, PASSWORD_DEFAULT);

        // Insert into livreurs table
        $stmt = $mysqli->prepare("INSERT INTO livreurs (nom, email, telephone, ville_id, mot_de_passe, statut) VALUES (?, ?, ?, ?, ?, 'actif')");
        $stmt->bind_param('sssis', $nom, $email, $telephone, $ville_id, $pw_hash);

        if ($stmt->execute()) {
            $message = "Livreur ajouté avec succès.";
        } else {
            $message = "Erreur lors de la création (email déjà utilisé ?)";
        }
    }

    require __DIR__ . '/../../views/admin_add_livreur.php';
}

}
?>
