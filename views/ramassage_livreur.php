<?php
require_once __DIR__ . '/../config/config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// Numéro scanné :
$id_colis = trim($_GET['id'] ?? '');
if ($id_colis) {
    $stmt = $mysqli->prepare("UPDATE colis SET statut='Pris en charge', historique=CONCAT(IFNULL(historique,''),' | Ramassé par livreur à ',NOW()) WHERE numero_colis=?");
    $stmt->bind_param('s', $id_colis);
    $stmt->execute();
    echo "Statut mis à jour !";
} else {
    echo "Pas de colis à mettre à jour.";
}
?>
