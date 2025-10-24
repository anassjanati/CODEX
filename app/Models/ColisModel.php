<?php
class ColisModel {

    public static function getStatsByClient($mysqli, $client_id) {
        $stats = ['attente'=>0, 'livre'=>0, 'retourne'=>0];

        // Colis en attente
        $stmt = $mysqli->prepare("SELECT COUNT(*) as c FROM colis WHERE statut = 'En attente' AND cree_par = ?");
        $stmt->bind_param('i', $client_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stats['attente'] = $row['c'] ?? 0;

        // Colis livrés
        $stmt = $mysqli->prepare("SELECT COUNT(*) as c FROM colis WHERE statut = 'Livré' AND cree_par = ?");
        $stmt->bind_param('i', $client_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stats['livre'] = $row['c'] ?? 0;

        // Colis retournés
        $stmt = $mysqli->prepare("SELECT COUNT(*) as c FROM colis WHERE statut = 'Retourné' AND cree_par = ?");
        $stmt->bind_param('i', $client_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stats['retourne'] = $row['c'] ?? 0;

        return $stats;
    }

    public static function getByClient($mysqli, $client_id, $statut = null) {
        $q = "SELECT * FROM colis WHERE cree_par=?";
        $params = [ $client_id ]; $types = "i";
        if ($statut) { $q .= " AND statut=?"; $params[] = $statut; $types.="s"; }
        $q .= " ORDER BY date_creation DESC";
        $stmt = $mysqli->prepare($q);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        return $data;
    }

    public static function getById($mysqli, $id) {
        $stmt = $mysqli->prepare("SELECT * FROM colis WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Création de colis simple brouillon
    public static function create($mysqli, $client_id, $numero_colis, $ville) {
        $statut = "Brouillon";
        $historique = "Colis créé au statut Brouillon, " . date('d/m/Y H:i');
        $stmt = $mysqli->prepare("INSERT INTO colis (cree_par, numero_colis, ville_id, statut, historique, date_creation) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param('issss', $client_id, $numero_colis, $ville, $statut, $historique);
        if ($stmt->execute()) {
            return $mysqli->insert_id;
        }
        return false;
    }

    // Validation colis
    public static function valider($mysqli, $id) {
        $row = self::getById($mysqli, $id);
        if (!$row || $row['statut'] !== 'Brouillon') return false;
        $historique = trim($row['historique'] . "\nValidé par client, statut En attente, " . date('d/m/Y H:i'));
        $stmt = $mysqli->prepare("UPDATE colis SET statut='En attente', historique=? WHERE id=?");
        $stmt->bind_param('si', $historique, $id);
        return $stmt->execute();
    }

    public static function detail($id) {
        session_start();
        require_once __DIR__ . '/../../config/config.php';
        require_once __DIR__ . '/../Models/ColisModel.php';

        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

        // On récupère le colis par son id
        $colis = ColisModel::getById($mysqli, $id);

        // Optionnel: vérifier l'appartenance client avant d'afficher
        require __DIR__ . '/../../views/colis_detail.php';
    }

    // MÉTHODE CRÉATION AVEC CODE_COLIS AUTOMATIQUE !
    public static function createFull($mysqli, $data) {
        $code_envoi = ''; // Pour l'insert, la colonne doit accepter la chaîne vide
        $stmt = $mysqli->prepare(
            "INSERT INTO colis (
                code_envoi, numero_commande, montant, nom_complet, telephone, adresse, 
                ville_id, secteur_id, produit_id, quantite, ouverture_colis, 
                recuperation_ancien_colis, commentaire, statut, etat_paiement, cree_par, date_creation
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param(
            'ssdsssiiiiissssi',
            $code_envoi,
            $data['numero_commande'],
            $data['montant'],
            $data['nom_complet'],
            $data['telephone'],
            $data['adresse'],
            $data['ville_id'],
            $data['secteur_id'],
            $data['produit_id'],
            $data['quantite'],
            $data['ouverture_colis'],
            $data['recuperation_ancien_colis'],
            $data['commentaire'],
            $data['statut'],
            $data['etat_paiement'],
            $data['cree_par']
        );
        $ok = $stmt->execute();
        $insert_id = $mysqli->insert_id;
        if ($ok) {
            $code = "COD" . $data['cree_par'] . "MA" . $insert_id;
            $stmt_update = $mysqli->prepare("UPDATE colis SET code_envoi = ? WHERE id = ?");
            $stmt_update->bind_param('si', $code, $insert_id);
            $stmt_update->execute();
        }
        return $ok ? $insert_id : null;
    }

    public static function importFromXLS_Mysqli($mysqli, $filePath, $client_id) {
        require_once 'vendor/autoload.php'; // PhpSpreadsheet
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        array_shift($rows); // Skip header
        $imported = 0; $errors = [];
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            if (empty($row[0])) continue;
            $stmt = $mysqli->prepare(
                "INSERT INTO colis (cree_par, nom_complet, adresse, telephone, ville_id, montant, numero_commande, statut, date_creation) VALUES (?, ?, ?, ?, ?, ?, ?, 'En attente', NOW())"
            );
            $ville_id = 1; // Pour la démo, à adapter si besoin
            $stmt->bind_param(
                'isssids',
                $client_id,
                $row[0],
                $row[1],
                $row[2],
                $ville_id,
                $row[4],
                $row[5]
            );
            $ok = $stmt->execute();
            if ($ok)
                $imported++;
            else
                $errors[] = "Ligne $rowNumber: Erreur SQL";
        }
        return ['success' => true, 'imported' => $imported, 'errors' => $errors];
    }

    public static function getLastActivities($mysqli, $client_id, $limit = 10) {
        $activities = [];
        $stmt = $mysqli->prepare(
            "SELECT code_envoi AS numero_colis, statut, DATE_FORMAT(date_creation, '%d/%m/%Y') AS created_at 
             FROM colis 
             WHERE cree_par=? 
             ORDER BY date_creation DESC 
             LIMIT ?"
        );
        $stmt->bind_param('ii', $client_id, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) $activities[] = $row;
        return $activities;
    }

    public static function sommeColis($mysqli, $ids = []) {
    if (empty($ids)) return 0;
    // Sécurisation : force integer uniquement
    $ids = array_map('intval', $ids);
    $in  = implode(',', $ids);
    $query = "SELECT SUM(montant) as total FROM colis WHERE id IN ($in)";
    $result = $mysqli->query($query);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

}
?>
