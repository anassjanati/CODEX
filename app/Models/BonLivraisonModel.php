<?php
// app/Models/BonLivraisonModel.php

class BonLivraisonModel {

    public static function getAll($mysqli, $client_id = null, $statut = null) {
        $sql = "SELECT * FROM bons_livraison WHERE archived=0";
        $params = []; $types = "";
        if ($client_id) { $sql .= " AND client_id=?"; $params[] = $client_id; $types .= "i"; }
        if ($statut)    { $sql .= " AND statut=?";    $params[] = $statut;    $types .= "s"; }
        $sql .= " ORDER BY date_gen DESC";
        $stmt = $mysqli->prepare($sql);
        if (count($params)) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $bons = [];
        while ($row = $result->fetch_assoc()) $bons[] = $row;
        return $bons;
    }

    public static function getById($mysqli, $id) {
        $stmt = $mysqli->prepare("SELECT * FROM bons_livraison WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($mysqli, $data, $colis_ids = []) {
    // Génération numéro unique de bon
    $numero_bon = 'BL' . date('YmdHis') . rand(100,999);
    
    // Préparer toutes les variables AVANT le bind_param
    $client_id = $data['client_id'];
    $statut = $data['statut'] ?? 'généré';
    $livreur_id = $data['livreur_id'] ?? null;
    $destinataire_nom = $data['destinataire_nom'] ?? '';
    $destinataire_telephone = $data['destinataire_telephone'] ?? '';
    $destinataire_adresse = $data['destinataire_adresse'] ?? '';
    $montant = $data['montant'] ?? 0;
    $historique = $data['historique'] ?? '';
    $fichier_pdf = $data['fichier_pdf'] ?? '';
    $signature = $data['signature'] ?? '';
    $created_by = $data['created_by'] ?? $data['client_id'];
    
    $stmt = $mysqli->prepare(
        "INSERT INTO bons_livraison 
        (numero_bon, client_id, date_gen, statut, livreur_id, destinataire_nom, destinataire_telephone, destinataire_adresse, montant, historique, fichier_pdf, signature, created_by)
        VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    
    // 12 paramètres : s i s i s s s d s s s i
    $stmt->bind_param(
        'sisisssdsssi',
        $numero_bon,              // s
        $client_id,               // i
        $statut,                  // s
        $livreur_id,              // i
        $destinataire_nom,        // s
        $destinataire_telephone,  // s
        $destinataire_adresse,    // s
        $montant,                 // d
        $historique,              // s
        $fichier_pdf,             // s
        $signature,               // s
        $created_by               // i
    );
    
    $stmt->execute();
    $bon_id = $mysqli->insert_id;

    // Associer les colis au bon
    if ($bon_id && count($colis_ids)) {
        foreach ($colis_ids as $colis_id) {
            $stmt2 = $mysqli->prepare("INSERT INTO bon_colis (bon_id, colis_id) VALUES (?, ?)");
            $stmt2->bind_param("ii", $bon_id, $colis_id);
            $stmt2->execute();
        }
    }
    return $bon_id;
}


    public static function getColisForBon($mysqli, $bon_id) {
        $sql = "SELECT c.* FROM bon_colis bc JOIN colis c ON bc.colis_id = c.id WHERE bc.bon_id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $bon_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $colis = [];
        while ($row = $result->fetch_assoc()) $colis[] = $row;
        return $colis;
    }

    public static function addColisToBon($mysqli, $bon_id, $colis_id) {
        $stmt = $mysqli->prepare("INSERT IGNORE INTO bon_colis (bon_id, colis_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $bon_id, $colis_id);
        return $stmt->execute();
    }

    public static function removeColisFromBon($mysqli, $bon_id, $colis_id) {
        $stmt = $mysqli->prepare("DELETE FROM bon_colis WHERE bon_id=? AND colis_id=?");
        $stmt->bind_param("ii", $bon_id, $colis_id);
        return $stmt->execute();
    }

    public static function updateStatut($mysqli, $bon_id, $statut, $historique = null) {
        $sql = "UPDATE bons_livraison SET statut=?, historique=? WHERE id=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ssi', $statut, $historique, $bon_id);
        return $stmt->execute();
    }

    public static function archive($mysqli, $bon_id) {
        $stmt = $mysqli->prepare("UPDATE bons_livraison SET archived=1 WHERE id=?");
        $stmt->bind_param('i', $bon_id);
        return $stmt->execute();
    }

    public static function getBonsByColisId($mysqli, $colis_id) {
        $sql = "SELECT bl.* FROM bons_livraison bl JOIN bon_colis bc ON bl.id = bc.bon_id WHERE bc.colis_id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $colis_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $bons = [];
        while ($row = $result->fetch_assoc()) $bons[] = $row;
        return $bons;
    }
}
?>
