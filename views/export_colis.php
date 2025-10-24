<?php
session_start();
require_once __DIR__ . '/../config/config.php';
header("Content-Type: text/csv");
header("Content-Disposition: attachment;filename=mes_colis.csv");

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$email = $_SESSION['client'] ?? null;
if (!$email) { exit; }
$stmt = $mysqli->prepare("SELECT id FROM clients WHERE email=?");
$stmt->bind_param('s', $email);
$stmt->execute(); $result = $stmt->get_result(); $user = $result->fetch_assoc();
$client_id = $user['id'] ?? 0;

if ($client_id) {
    $stmt = $mysqli->prepare("SELECT numero_colis, ville, statut, historique, created_at FROM colis WHERE client_id=?");
    $stmt->bind_param('i', $client_id);
    $stmt->execute(); $result = $stmt->get_result();
    echo "Numero colis,Ville,Statut,Historique,Date\n";
    while ($row = $result->fetch_assoc()) {
        echo '"' . implode('","', array_map('htmlspecialchars', $row)) . '"' . "\n";
    }
}
?>
