<?php
// app/Controllers/ClientController.php

require_once __DIR__ . '/../Models/ColisModel.php';
require_once __DIR__ . '/../Models/ProduitModel.php';  // <-- AJOUTER ICI, PAS DANS LA MÉTHODE
require_once __DIR__ . '/../../config/config.php';

class ClientController
{
    public static function dashboard()
    {
        session_start();
        if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
    }

        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

        $email = $_SESSION['client'] ?? null;
        $stmt = $mysqli->prepare("SELECT id, nom FROM clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $client_id = $user ? $user['id'] : null;
        $client_nom = $user ? $user['nom'] : '';

        // Stats and activities via your ColisModel
        $stats = ($client_id) ? ColisModel::getStatsByClient($mysqli, $client_id) : ['attente'=>0, 'livre'=>0, 'retourne'=>0];
        $activities = ($client_id) ? ColisModel::getLastActivities($mysqli, $client_id, 10) : [];

        require __DIR__ . '/../../views/client_dashboard.php';
    }

    public static function mesColis()
{
    session_start();
    if (empty($_SESSION['client'])) {
    header('Location: index.php?page=login');
    exit;
}

    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

    $email = $_SESSION['client'] ?? null;
    $stmt = $mysqli->prepare("SELECT id, nom FROM clients WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $client_id = $user ? $user['id'] : null;
    $client_nom = $user ? $user['nom'] : '';

    // Optionally filter by status (e.g. from get param ?statut=Livré)
    $statut = isset($_GET['statut']) ? $_GET['statut'] : null;

    $colis_list = ($client_id) ? ColisModel::getByClient($mysqli, $client_id, $statut) : [];

    require __DIR__ . '/../../views/client_colis_list.php';
}

    public static function colisEnAttente()
{
    session_start();
    if (empty($_SESSION['client'])) {
    header('Location: index.php?page=login');
    exit;
}
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

    $email = $_SESSION['client'] ?? null;
    $stmt = $mysqli->prepare("SELECT id, nom FROM clients WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $client_id = $user ? $user['id'] : null;
    $client_nom = $user ? $user['nom'] : '';
    $produits = ProduitModel::getAll($mysqli, $client_id);


    $colis_list = ($client_id) ? ColisModel::getByClient($mysqli, $client_id, 'En attente') : [];

    require_once __DIR__ . '/../Models/ProduitModel.php';
    require __DIR__ . '/../../views/client_colis_en_attente.php';
}

    public static function importationColis()
{
    session_start();
    if (empty($_SESSION['client'])) {
    header('Location: index.php?page=login');
    exit;
}
    $error = '';
    $success = '';

    if (!empty($_FILES['fichier']) && $_FILES['fichier']['error'] === 0) {
        require_once __DIR__ . '/../Models/ColisModel.php';
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

        $filePath = $_FILES['fichier']['tmp_name'];
        // You must implement ColisModel::importFromXLS_Mysqli($mysqli, $filePath, $client_id)
        $email = $_SESSION['client'] ?? null;
        $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $client_id = $user ? $user['id'] : null;

        $result = ColisModel::importFromXLS_Mysqli($mysqli, $filePath, $client_id);
        if ($result['success']) {
            $success = "Importation réussie ! " . $result['imported'] . " colis importés.";
        } else {
            $error = $result['error'] ?? 'Erreur inconnue';
        }
    }

    require __DIR__ . '/../../views/client_importation_colis.php';
    
}

public static function ajoutColis() {
    session_start();
    if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
    }
     $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($mysqli->connect_errno) die("Erreur MySQL: " . $mysqli->connect_error);

    // Récupérer id du client
    $email = $_SESSION['client'] ?? null;
    $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $client_id = $user ? $user['id'] : null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'numero_commande' => $_POST['numero_commande'],
            'montant' => isset($_POST['prix']) ? $_POST['prix'] : 0,
            'nom_complet' => $_POST['nom_complet'],
            'telephone' => $_POST['telephone'],
            'adresse' => $_POST['adresse'],
            'ville_id' => $_POST['ville_id'],
            'secteur_id' => $_POST['secteur_id'] ?? null,
            'produit_id' => $_POST['produit_id'] ?? null,
            'quantite' => $_POST['quantite'] ?? 1,
            'ouverture_colis' => isset($_POST['ouverture_colis']) ? 1 : 0,
            'recuperation_ancien_colis' => isset($_POST['recuperation_ancienne_colis']) ? 1 : 0,
            'commentaire' => $_POST['commentaire'] ?? "",
            'statut' => 'En attente',
            'etat_paiement' => 'Non payé', // <-- AJOUT OBLIGATOIRE
            'cree_par' => $client_id // IMPORTANT !
        ];
        ColisModel::createFull( $mysqli,$data); // Appelle bien ta bonne méthode de création

        // Redirection après ajout
        header('Location: index.php?page=colis-en-attente');
        exit();
    }
}


    public static function produits()
{
    session_start();
    if (empty($_SESSION['client'])) {
        header('Location: index.php?page=login');
        exit;
    }
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $email = $_SESSION['client'] ?? null;
    $stmt = $mysqli->prepare("SELECT id FROM clients WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $client_id = $user ? $user['id'] : null;

    $produits = ProduitModel::getAll($mysqli, $client_id);

    $success = '';
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'nom'       => $_POST['nom'],
            'reference' => $_POST['reference'],
            'prix'      => $_POST['prix'],
            'stock'     => $_POST['stock'],
            'client_id' => $client_id
        ];
        $res = ProduitModel::add($mysqli, $data);
        if ($res === 'duplicate') {
            $message = '<div class="alert alert-warning">La référence existe déjà : veuillez entrer une référence différente.</div>';
        } elseif ($res === 'ok') {
            $message = '<div class="alert alert-success">Produit ajouté avec succès.</div>';
        } else {
            $message = '<div class="alert alert-danger">Une erreur SQL s\'est produite.</div>';
        }
        $produits = ProduitModel::getAll($mysqli, $client_id);
    }

    require __DIR__ . '/../../views/client_produits.php';
}

}
?>
