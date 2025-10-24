<?php
class ProduitModel {
    public static function getAll($mysqli, $client_id) {
    $sql = "SELECT * FROM produits WHERE actif=1 AND client_id = ? ORDER BY nom ASC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $client_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $list = [];
    while ($row = $result->fetch_assoc()) $list[] = $row;
    return $list;
    }
public static function add($mysqli, $data) {
    // 1. Vérifier que chaque champ clé est bien présent et non null
    if (
        empty($data['nom']) || 
        empty($data['reference']) ||
        !isset($data['prix']) ||  // permet prix = 0, mais pas NULL
        !isset($data['stock'])    // permet stock = 0, mais pas NULL
    ) {
        return 'invalid';
    }

    // 2. Check for duplicate reference
    $stmt = $mysqli->prepare("SELECT id FROM produits WHERE reference = ?");
    $stmt->bind_param('s', $data['reference']);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        return 'duplicate';
    }

    // 3. Insertion
    $stmt = $mysqli->prepare("INSERT INTO produits (nom, reference, prix, stock, actif, client_id) VALUES (?, ?, ?, ?, 1, ?)");
    $stmt->bind_param('ssdii', $data['nom'], $data['reference'], $data['prix'], $data['stock'], $data['client_id']);
    return $stmt->execute() ? 'ok' : 'error';
}
}
?>
