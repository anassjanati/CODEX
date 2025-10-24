<?php
// app/Controllers/ColisController.php
require_once __DIR__ . '/../Models/ProduitModel.php';

class ColisController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getColis($filters = []) {
        $sql = "SELECT c.*, v.nom as ville_nom, p.nom as produit_nom, p.reference as produit_ref,
                       DATE_FORMAT(c.date_creation, '%d/%m/%Y') as date_creation_formatted,
                       DATE_FORMAT(c.date_ramassage, '%d/%m/%Y') as date_ramassage_formatted,
                       DATE_FORMAT(c.date_livraison, '%d/%m/%Y') as date_livraison_formatted
                FROM colis c 
                LEFT JOIN villes v ON c.ville_id = v.id 
                LEFT JOIN produits p ON c.produit_id = p.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (c.code_envoi LIKE ? OR c.numero_commande LIKE ? OR c.nom_complet LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        if (!empty($filters['ville_id'])) {
            $sql .= " AND c.ville_id = ?";
            $params[] = $filters['ville_id'];
        }
        if (!empty($filters['produit_id'])) {
            $sql .= " AND c.produit_id = ?";
            $params[] = $filters['produit_id'];
        }
        if (!empty($filters['statut'])) {
            $sql .= " AND c.statut = ?";
            $params[] = $filters['statut'];
        }
        if (!empty($filters['date_debut'])) {
            $sql .= " AND DATE(c.date_creation) >= ?";
            $params[] = $filters['date_debut'];
        }
        if (!empty($filters['date_fin'])) {
            $sql .= " AND DATE(c.date_creation) <= ?";
            $params[] = $filters['date_fin'];
        }
        $sql .= " ORDER BY c.date_creation DESC";
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . intval($filters['limit']);
            if (!empty($filters['offset'])) {
                $sql .= " OFFSET " . intval($filters['offset']);
            }
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getColisEnAttente($filters = []) {
        $filters['statut'] = 'En attente';
        return $this->getColis($filters);
    }

    // IMPORTANT: nouvelle version createColis (compatible avec createFull du Model)
    public static function createColis($mysqli, $data) {
        // On force les bons champs + valeurs par défaut
        $data['statut'] = $data['statut'] ?? 'En attente';
        $data['etat_paiement'] = $data['etat_paiement'] ?? 'Non payé';
        $data['cree_par'] = $data['cree_par'] ?? (isset($data['client_id']) ? $data['client_id'] : null);

        // la fonction du modèle fait l'insertion et la MAJ du code colis
        // DEBUG : Affiche le client_id et cree_par juste avant
        return ColisModel::createFull($mysqli, $data);
    }

    public static function generateBarcode() {
    $colis_id = $_GET['id'] ?? 0;
    
    if (!$colis_id) {
        die('ID colis manquant');
    }
    
    require_once __DIR__ . '/../../config/config.php';
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $colis = ColisModel::getById($mysqli, $colis_id);
    
    if (!$colis) {
        die('Colis introuvable');
    }
    
    // Génération du code-barres
    require_once __DIR__ . '/../../vendor/autoload.php';
    $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
    
    // Code 128 (supporte lettres + chiffres)
    $barcode = $generator->getBarcode($colis['code_envoi'], $generator::TYPE_CODE_128);
    
    // Envoi de l'image
    header('Content-Type: image/png');
    echo $barcode;
    exit;
}


    public function updateStatus($colisId, $newStatus, $comment = null) {
        try {
            $this->db->beginTransaction();
            $current = $this->db->prepare("SELECT statut FROM colis WHERE id = ?");
            $current->execute([$colisId]);
            $currentStatus = $current->fetchColumn();
            if (!$currentStatus) {
                throw new Exception("Colis non trouvé");
            }
            $sql = "UPDATE colis SET statut = ?";
            $params = [$newStatus];
            switch ($newStatus) {
                case 'Ramassé':
                    $sql .= ", date_ramassage = NOW()";
                    break;
                case 'Livré':
                    $sql .= ", date_livraison = NOW(), etat_paiement = 'Facturé'";
                    break;
                case 'Retourné':
                    $sql .= ", date_livraison = NOW()";
                    break;
            }
            $sql .= " WHERE id = ?";
            $params[] = $colisId;
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $this->addStatusHistory($colisId, $currentStatus, $newStatus, $comment);
            $this->db->commit();
            return ['success' => true];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private function addStatusHistory($colisId, $oldStatus, $newStatus, $comment = null) {
        $sql = "INSERT INTO colis_statut_historique (colis_id, ancien_statut, nouveau_statut, commentaire, changed_by) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$colisId, $oldStatus, $newStatus, $comment, $_SESSION['user_id']]);
    }

    public function getColisDetails($id) {
        $sql = "SELECT c.*, v.nom as ville_nom, s.nom as secteur_nom, p.nom as produit_nom, p.reference as produit_ref
                FROM colis c 
                LEFT JOIN villes v ON c.ville_id = v.id 
                LEFT JOIN secteurs s ON c.secteur_id = s.id
                LEFT JOIN produits p ON c.produit_id = p.id 
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $colis = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$colis) { return null; }
        $historySQL = "SELECT h.*, u.nom as changed_by_name, 
                             DATE_FORMAT(h.date_changement, '%d/%m/%Y %H:%i') as date_formatted
                      FROM colis_statut_historique h 
                      LEFT JOIN users u ON h.changed_by = u.id 
                      WHERE h.colis_id = ? 
                      ORDER BY h.date_changement DESC";
        $historyStmt = $this->db->prepare($historySQL);
        $historyStmt->execute([$id]);
        $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);
        $callsSQL = "SELECT a.*, u.nom as created_by_name,
                           DATE_FORMAT(a.date_appel, '%d/%m/%Y %H:%i') as date_formatted
                    FROM colis_appels a 
                    LEFT JOIN users u ON a.created_by = u.id 
                    WHERE a.colis_id = ? 
                    ORDER BY a.date_appel DESC";
        $callsStmt = $this->db->prepare($callsSQL);
        $callsStmt->execute([$id]);
        $calls = $callsStmt->fetchAll(PDO::FETCH_ASSOC);
        return [
            'colis' => $colis,
            'history' => $history,
            'calls' => $calls
        ];
    }

    public function importFromXLS($filePath, $client_id) {
        try {
            require_once 'vendor/autoload.php';
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            array_shift($rows);
            $imported = 0;
            $errors = [];
            $this->db->beginTransaction();
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                if (empty($row[0])) continue;
                $data = [
                    'nom_complet' => $row[0],
                    'adresse' => $row[1],
                    'telephone' => $row[2],
                    'ville_id' => $row[3], // adapte selon le format du xls
                    'montant' => $row[4],
                    'numero_commande' => $row[5],
                    'produit_id' => $row[6] ?? null,
                    'quantite' => $row[7] ?? 1,
                    'cree_par' => $client_id,
                    'statut' => 'En attente',
                    'etat_paiement' => 'Non payé'
                ];
                $result = self::createColis($this->db, $data);
                if ($result && $result['success']) {
                    $imported++;
                } else {
                    $errors[] = "Ligne $rowNumber: " . ($result['error'] ?? "Erreur SQL");
                }
            }
            $this->db->commit();
            return [
                'success' => true,
                'imported' => $imported,
                'errors' => $errors
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function detail($id)
    {
        session_start();
        if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
        }
        require_once __DIR__ . '/../Models/ColisModel.php';
        require_once __DIR__ . '/../../config/config.php';
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);
        $colis = ColisModel::getById($mysqli, $id);
        require __DIR__ . '/../../views/client_colis_detail.php';
    }

    public function getStatistics($dateFrom = null, $dateTo = null) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'En attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN statut = 'Ramassé' THEN 1 ELSE 0 END) as ramasse,
                    SUM(CASE WHEN statut = 'Livré' THEN 1 ELSE 0 END) as livre,
                    SUM(CASE WHEN statut = 'Retourné' THEN 1 ELSE 0 END) as retourne,
                    SUM(CASE WHEN statut = 'Livré' THEN montant ELSE 0 END) as ca_livre,
                    AVG(CASE WHEN statut = 'Livré' THEN montant ELSE NULL END) as montant_moyen
                FROM colis 
                WHERE 1=1";
        $params = [];
        if ($dateFrom) {
            $sql .= " AND DATE(date_creation) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND DATE(date_creation) <= ?";
            $params[] = $dateTo;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
