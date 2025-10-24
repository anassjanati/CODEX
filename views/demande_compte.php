<link rel="stylesheet" href="Public/assets/style.css">
<?php
$success = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Protection XSS très basique
    function clean($v) { return htmlspecialchars(trim($v)); }
    $nom      = clean($_POST['nom'] ?? '');
    $societe  = clean($_POST['societe'] ?? '');
    $tel      = clean($_POST['tel'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $adresse  = clean($_POST['adresse'] ?? '');
    $message  = clean($_POST['message'] ?? '');

    // Validation simple
    if(strlen($nom) < 3) $errors[] = "Le nom est requis.";
    if(strlen($tel) < 6) $errors[] = "Téléphone requis.";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
    if(strlen($societe) < 2) $errors[] = "Société requise.";
    if(strlen($message) < 5) $errors[] = "Quelques mots sur vos besoins.";

   if(!$errors) {
    $to = "anassjanatiidrissi1@gmail.com";
    $subject = "Demande ouverture de compte - $nom";
    $content = "Société: $societe\nNom: $nom\nTel: $tel\nEmail: $email\nAdresse: $adresse\nMessage: $message";
    $headers = "From: $email\r\nReply-To: $email\r\n";
    mail($to, $subject, $content, $headers);
    $success = true;
}
}
?>

<section class="formulaire-section">
    <div class="container small">
        <h2>Demander l’ouverture d’un compte client</h2>
        <p>Remplissez ce formulaire, un conseiller vous recontactera rapidement pour activer votre espace client.</p>

        <?php if($success): ?>
            <div class="success-msg">Votre demande a bien été enregistrée.<br>Un conseiller va vous contacter sous peu.</div>
        <?php else: ?>
            <?php if($errors): ?>
                <div class="error-msg"><?=implode('<br>', $errors)?></div>
            <?php endif; ?>
            <form method="post" class="form-public">
                <label>Nom complet <span>*</span>
                    <input type="text" name="nom" required value="<?=htmlspecialchars($_POST['nom'] ?? '')?>">
                </label>
                <label>Société <span>*</span>
                    <input type="text" name="societe" required value="<?=htmlspecialchars($_POST['societe'] ?? '')?>">
                </label>
                <label>Téléphone <span>*</span>
                    <input type="text" name="tel" required value="<?=htmlspecialchars($_POST['tel'] ?? '')?>">
                </label>
                <label>Email <span>*</span>
                    <input type="email" name="email" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
                </label>
                <label>Adresse
                    <input type="text" name="adresse" value="<?=htmlspecialchars($_POST['adresse'] ?? '')?>">
                </label>
                <label>Détail de la demande <span>*</span>
                    <textarea name="message" rows="4" required><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
                </label>
                <button type="submit" class="btn-cta">Envoyer la demande</button>
            </form>
        <?php endif; ?>
    </div>
</section>
