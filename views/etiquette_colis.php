<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Models/ColisModel.php';

$colis_id = $_GET['id'] ?? 0;
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$colis = ColisModel::getById($mysqli, $colis_id);

if (!$colis) die('Colis introuvable');

// Récupérer infos client expéditeur
$stmt = $mysqli->prepare("SELECT nom, telephone FROM clients WHERE id = ?");
$stmt->bind_param('i', $colis['cree_par']);
$stmt->execute();
$expediteur = $stmt->get_result()->fetch_assoc();

// Récupérer nom de la ville
$stmt = $mysqli->prepare("SELECT nom FROM villes WHERE id = ?");
$stmt->bind_param('i', $colis['ville_id']);
$stmt->execute();
$ville = $stmt->get_result()->fetch_assoc();

require_once __DIR__ . '/../vendor/autoload.php';
$generator = new Picqer\Barcode\BarcodeGeneratorSVG();
$barcode = $generator->getBarcode($colis['code_envoi'], $generator::TYPE_CODE_128, 2, 60);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Étiquette - <?= htmlspecialchars($colis['code_envoi']) ?></title>
    <style>
        @page {
            size: 10cm 7cm;
            margin: 0;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .etiquette {
            width: 10cm;
            height: 7cm;
            border: 3px solid #000;
            box-sizing: border-box;
            position: relative;
            background: white;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 10px;
            border-bottom: 2px solid #000;
        }
        .logo {
            width: 100px;
        }
        .barcode-header {
            text-align: center;
            flex: 1;
            margin-left: 10px;
        }
        .barcode-header svg {
            height: 50px;
        }
        .code-text {
            font-size: 14px;
            font-weight: bold;
            margin-top: 2px;
        }
        .content {
            display: flex;
            height: calc(100% - 110px);
        }
        .expediteur {
            width: 50%;
            border-right: 2px solid #000;
            padding: 8px;
        }
        .destinataire {
            width: 50%;
            padding: 8px;
        }
        .section-title {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        .info-line {
            font-size: 10px;
            margin: 3px 0;
            line-height: 1.3;
        }
        .info-label {
            font-weight: bold;
        }
        .montant {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-top: 5px;
        }
        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 5px 10px;
            border-top: 2px solid #000;
            font-size: 10px;
            box-sizing: border-box;
        }
        .btn-print {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">Imprimer</button>
    
    <div class="etiquette">
        <!-- Header avec logo et code-barres -->
        <div class="header">
            <img src="Public/assets/images/logo.png" alt="COD " class="logo">
            <div class="barcode-header">
                <?= $barcode ?>
                <div class="code-text">★ <?= htmlspecialchars($colis['code_envoi']) ?> ★</div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <!-- Section Expéditeur -->
            <div class="expediteur">
                <div class="section-title">Expéditeur</div>
                <div class="info-line">
                    <span class="info-label">Nom :</span> <?= htmlspecialchars($expediteur['nom'] ?? 'N/A') ?>
                </div>
                <div class="info-line">
                    <span class="info-label">N° SMS :</span> <?= htmlspecialchars($expediteur['telephone'] ?? 'N/A') ?>
                </div>
                <div class="info-line">
                    <span class="info-label">N° de cmd :</span> <?= htmlspecialchars($colis['numero_commande'] ?? 'N/A') ?>
                </div>
                <div class="info-line">
                    <span class="info-label">CRBT :</span> <strong><?= htmlspecialchars($colis['montant'] ?? '0') ?> Dhs</strong>
                </div>
                <div class="info-line">
                    <span class="info-label">Produit(s) :</span> 
                    <?php
                    // Récupérer le nom du produit si disponible
                    if (!empty($colis['produit_id'])) {
                        $stmt = $mysqli->prepare("SELECT nom FROM produits WHERE id = ?");
                        $stmt->bind_param('i', $colis['produit_id']);
                        $stmt->execute();
                        $produit = $stmt->get_result()->fetch_assoc();
                        echo htmlspecialchars($produit['nom'] ?? 'N/A');
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </div>
                <div class="info-line">
                    <span class="info-label">Qty :</span> <?= htmlspecialchars($colis['quantite'] ?? '1') ?>
                </div>
            </div>

            <!-- Section Destinataire -->
            <div class="destinataire">
                <div class="section-title">Destinataire</div>
                <div class="info-line">
                    <span class="info-label">Nom & Prénom :</span> <?= htmlspecialchars($colis['nom_complet']) ?>
                </div>
                <div class="info-line">
                    <span class="info-label">N° Tél :</span> <?= htmlspecialchars($colis['telephone']) ?>
                </div>
                <div class="info-line">
                    <span class="info-label">Adresse :</span> <?= htmlspecialchars($colis['adresse']) ?>
                </div>
                <div class="info-line">
                    <span class="info-label">Ville :</span> <strong><?= htmlspecialchars($ville['nom'] ?? 'N/A') ?></strong>
                </div>
                <div class="montant">
                     <br>
                    <?= htmlspecialchars($colis['montant'] ?? '0') ?> Dhs
                </div>
            </div>
        </div>

</body>
</html>
