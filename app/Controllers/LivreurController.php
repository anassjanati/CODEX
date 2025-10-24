<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../Models/ColisModel.php';
session_start();


class LivreurController {
    // Dashboard: Assigned parcels
    public static function dashboard() {
        if (empty($_SESSION['livreur'])) {
            header('Location: index.php?page=livreur-login');
            exit;
        }

        $livreur = $_SESSION['livreur'];
        $livreur_id = $livreur['id'];
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Fetch assigned parcels
        $stmt = $mysqli->prepare(
            "SELECT c.*, cl.nom AS client_nom
             FROM colis c
             LEFT JOIN clients cl ON cl.id = c.cree_par
             WHERE c.livreur_id = ?
             AND c.statut IN ('En attente', 'En transit', 'Ramassé')
             ORDER BY c.date_creation DESC"
        );
        $stmt->bind_param('i', $livreur_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $colis_list = [];
        while ($row = $result->fetch_assoc()) $colis_list[] = $row;

        require __DIR__ . '/../../views/livreur_dashboard.php';
    }

    // Status change handler
    public static function changeColisStatut() {
        if (empty($_SESSION['livreur'])) {
            header('Location: index.php?page=livreur-login');
            exit;
        }
        $livreur = $_SESSION['livreur'];
        $livreur_id = $livreur['id'];

        $message = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['statut'])) {
            $colis_id = intval($_POST['id']);
            $nouveau_statut = $_POST['statut'];
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            // Use central model logic to update and log history
            if (ColisModel::updateStatut($mysqli, $colis_id, $nouveau_statut, $livreur_id)) {
                $message = "Statut mis à jour !";
            } else {
                $message = "Erreur dans la mise à jour du statut.";
            }
        }
        // Reload dashboard after status change
        self::dashboard();
    }
}
?>