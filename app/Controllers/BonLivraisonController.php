<?php
// app/Controllers/BonLivraisonController.php

require_once __DIR__ . '/../Models/BonLivraisonModel.php';
require_once __DIR__ . '/../Models/ColisModel.php';
require_once __DIR__ . '/../../config/config.php';

// Pour PDF : require_once __DIR__ . '/../../vendor/autoload.php'; (si tu utilises DomPDF ou TCPDF)

class BonLivraisonController {
    // Liste des bons (avec filtrage simple)
    public static function index() {
        session_start();
        if (empty($_SESSION['client'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);
        $email = $_SESSION['client'];
        $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $client_id = $user['id'];
        $statut = isset($_GET['statut']) ? $_GET['statut'] : null;
        $bons = BonLivraisonModel::getAll($mysqli, $client_id, $statut);
        require __DIR__ . '/../../views/bon_livraison_list.php';
    }

    // Afficher le détail d'un bon
    public static function detail() {
    session_start();
    if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
    }
    
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) {
        die("Erreur MySQL: " . $mysqli->connect_error);
    }
    
    $bon_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($bon_id === 0) {
        header('Location: index.php?page=Bons-de-livraison');
        exit;
    }
    
    $bon = BonLivraisonModel::getById($mysqli, $bon_id);
    
    if (!$bon) {
        $_SESSION['error'] = "Bon de livraison introuvable";
        header('Location: index.php?page=Bons-de-livraison');
        exit;
    }
    
    $colis = BonLivraisonModel::getColisForBon($mysqli, $bon_id);
    
    // Charger la vue
    require __DIR__ . '/../../views/bon_livraison_detail.php';
}


    // Générer un nouveau bon, associer les colis sélectionnés en POST
    public static function create() {
        session_start();
        if (empty($_SESSION['client'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $email = $_SESSION['client'];
        $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $client_id = $user['id'];
        
        // Colis "en attente", non inclus dans un bon déjà généré
        $query = "SELECT c.* FROM colis c
                  WHERE c.cree_par = ? AND c.statut = 'En attente'
                  AND NOT EXISTS (
                      SELECT 1 FROM bon_colis bc WHERE bc.colis_id = c.id
                  ) ORDER BY c.date_creation ASC";
        $stmt2 = $mysqli->prepare($query);
        $stmt2->bind_param('i', $client_id);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $colis_list = [];
        while ($row = $result->fetch_assoc()) $colis_list[] = $row;
        
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['colis_selection'])) {
            // Les IDs de colis sélectionnés
            $colis_ids = array_map('intval', $_POST['colis_selection']);
            // Infos pour l'entête du bon
            $data = [
                'client_id' => $client_id,
                'statut' => 'généré',
                'livreur_id' => null,
                'destinataire_nom' => '', // champ optionnel, à adapter si tu veux
                'montant' => ColisModel::sommeColis($mysqli, $colis_ids), // à faire: méthode pour somme montant
                'historique' => 'Bon généré le ' . date('d/m/Y H:i'),
                'created_by' => $client_id
            ];
            $bon_id = BonLivraisonModel::create($mysqli, $data, $colis_ids);
            if ($bon_id) {
                $success = 'Bon de livraison généré !';
                header("Location: index.php?page=bon-livraison-detail&id=".$bon_id); exit;
            }
        }
        require __DIR__ . '/../../views/bon_livraison_create.php';
    }

    // Générer et télécharger le PDF (à adapter selon ta librairie PDF)
    public static function downloadPdf() {
    require_once __DIR__ . '/../../vendor/autoload.php'; // Adapte selon ton chemin !

    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $bon_id = $_GET['id'] ?? 0;
    $bon = BonLivraisonModel::getById($mysqli, $bon_id);
    $colis = BonLivraisonModel::getColisForBon($mysqli, $bon_id);

    if (!$bon) die('Bon de livraison introuvable');

    $html = '<h1 style="text-align:center">Bon de livraison</h1>';
    $html .= '<p><strong>Numéro du bon :</strong> ' . htmlspecialchars($bon['numero_bon']) . '<br>';
    $html .= '<strong>Date :</strong> ' . htmlspecialchars(date('d/m/Y H:i', strtotime($bon['date_gen']))) . '<br>';
    $html .= '<strong>Statut :</strong> ' . htmlspecialchars($bon['statut']) . '</p>';
    $html .= '<table border="1" style="width:100%;border-collapse:collapse">';
    $html .= '<thead><tr><th>Code Colis</th><th>Nom Complet</th><th>Montant</th><th>Adresse</th></tr></thead><tbody>';
    foreach ($colis as $c) {
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($c['code_envoi']) . '<br>';
        
        // Générer barcode en base64 pour inclusion PDF
        $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($c['code_envoi'], $generator::TYPE_CODE_128);
        $barcodeBase64 = 'data:image/png;base64,' . base64_encode($barcode);
        
        $html .= '<img src="' . $barcodeBase64 . '" style="width:150px;height:40px;">';
        $html .= '</td>';
        $html .= '<td>' . htmlspecialchars($c['nom_complet']) . '</td>';
        $html .= '<td>' . htmlspecialchars($c['montant'] ?? $c['prix'] ?? '') . '</td>';
        $html .= '<td>' . htmlspecialchars($c['adresse']) . '</td>';
        $html .= '</tr>';
    }
    $html .= '</tbody></table>';
    $html .= '<br><strong>Montant total à encaisser : </strong>' . htmlspecialchars(number_format($bon['montant'],2)) . ' MAD';
    $html .= '<br><strong>Historique : </strong>' . htmlspecialchars($bon['historique']);

    // Génération PDF
    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A6', 'portrait');
    $dompdf->render();

    // Forcer le téléchargement
    $dompdf->stream('BonLivraison_' . $bon['numero_bon'] . '.pdf', [ "Attachment" => 1 ]);
    exit;
}


    // Pour signer ou changer le statut d’un bon
    public static function signerBon() {
        // Ex : BonLivraisonModel::updateStatut($mysqli, $bon_id, 'signé', $historique);
    }

    public static function genererBon() {
    session_start();
    if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
    }
    
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $email = $_SESSION['client'];
    $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $client_id = $user['id'];
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['colis_selection'])) {
        $colis_ids = array_map('intval', $_POST['colis_selection']);
        
        // Calculer le montant total
        $montant_total = ColisModel::sommeColis($mysqli, $colis_ids);
        
        // Créer le bon
        $data = [
            'client_id' => $client_id,
            'statut' => 'généré',
            'montant' => $montant_total,
            'historique' => 'Bon généré le ' . date('d/m/Y H:i'),
            'created_by' => $client_id,
            'etat_paiement' => 'Non payé'
        ];
        
        $bon_id = BonLivraisonModel::create($mysqli, $data, $colis_ids);
        
        if ($bon_id) {
            $_SESSION['success'] = 'Bon Livraison ajouté avec succès';
            header("Location: index.php?page=bon-livraison-detail&id=" . $bon_id);
            exit;
        }
    }
    
    header('Location: index.php?page=cree-bon-livraison');
    exit;
}

}
?>
