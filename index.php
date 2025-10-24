<?php
error_reporting(E_ALL); // Turn on errors for debugging!
ini_set('display_errors', 1);

require_once __DIR__ . '/config/config.php';

$page = $_GET['page'] ?? 'accueil';

switch($page) {
    case 'login':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        AuthController::login(); // this will default to client login
        break;
    
    case 'logout':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        AuthController::logout();
        break;

    case 'livreur-logout':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        AuthController::livreurLogout();
        break;

    case 'admin-login':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        $_POST['role'] = 'admin'; // Explicitly set for admin login
        AuthController::login();
        break;
    
    case 'admin-livreurs':
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        AdminController::listLivreurs();
        break;
        
    case 'toggle-livreur':
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        AdminController::toggleLivreur();
        break;


    
    case 'livreur-login':
        require_once __DIR__ . '/app/Controllers/AuthController.php';
        AuthController::livreurLogin();
        break;
    

    case 'client-dashboard':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::dashboard();
        break;
    
    case 'admin-dashboard':
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        AdminController::dashboard();
        break;

    case 'livreur-dashboard':
        require_once __DIR__ . '/app/Controllers/LivreurController.php';
        LivreurController::dashboard();
        break;

    case 'admin-add-livreur':
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        AdminController::addLivreur();
        break;

    case 'mes-colis':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::mesColis();

        break;

    case 'mon-compte':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::monCompte();
        break;

    case 'export-colis':
        require_once __DIR__ . '/app/Controllers/ColisController.php';
        ColisController::exportColis();
        break;

    case 'importation-colis':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::importationColis();
        break;


    case 'colis-detail':
        require_once __DIR__ . '/app/Controllers/ColisController.php';
        ColisController::detail($_GET['id'] ?? 0);
        break;


    case 'colis-en-attente':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::colisEnAttente();
        break;


    case 'ajout-colis':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::ajoutColis();
        break;

    case 'produits':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::produits();
        break;

    case 'clients':
        require_once __DIR__ . '/app/Controllers/ClientsController.php';
        ClientsController::index();
        break;
    
    // ===== BONS DE LIVRAISON =====
    case 'colis-barcode':
    require_once __DIR__ . '/app/Controllers/ColisController.php';
    ColisController::generateBarcode();
    break;

    case 'etiquette-colis':
    require __DIR__ . '/views/etiquette_colis.php';
    break;

    case 'Bons-de-livraison':
    case 'bon-livraison-list':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::index();
        break;
    
    case 'cree-bon-livraison':
    case 'bon-livraison-create':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::create();
        break;

    case 'bon-livraison-detail':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::detail();
        break;

    case 'bon-livraison-pdf':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::downloadPdf();
        break;

    case 'ajouter-colis-au-bon':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::ajouterColisAuBon();
        break;

    case 'generer-bon-livraison':
        require_once __DIR__ . '/app/Controllers/BonLivraisonController.php';
        BonLivraisonController::genererBon();
        break;
    // ===== FIN BONS DE LIVRAISON =====


    case 'valider-colis-ajax':
        require_once __DIR__ . '/app/Controllers/ColisController.php';
        ColisController::validerColisAjax();
        break;

    case 'demande-compte':
        require_once __DIR__ . '/app/Controllers/ClientController.php';
        ClientController::demandeCompte();
        break;

    case 'services':
        require_once __DIR__ . '/app/Controllers/ServiceController.php';
        ServiceController::liste();
        break;

    case 'admin':
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        AdminController::dashboard();
        break;
    
    default:
        require_once __DIR__ . '/app/Controllers/AccueilController.php';
        AccueilController::index();
        break;
}
?>
