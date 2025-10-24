<?php
session_start();
require_once __DIR__.'/../config/config.php';
$mysqli = new mysqli(hostname: DB_HOST, username: DB_USER, password: DB_PASS, database: DB_NAME);
$email = $_SESSION['client'] ?? null;
if (!$email) { header(header: 'Location: login.php'); exit; }

// Récupération user
$stmt = $mysqli->prepare(query: "SELECT nom, email, tel, photo FROM clients WHERE email=?");
$stmt->bind_param(types: 's', var: $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Gestion upload
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['photo'])) {
    $img = $_FILES['photo'];
    if ($img['size']>0 && $img['error']==0) {
        $targetDir = "../Public/assets/images/avatars/";
        $ext = strtolower(string: pathinfo(path: $img['name'],flags: PATHINFO_EXTENSION));
        $fileName = "avatar_".md5(string: $email).'.'.$ext;
        $targetFile = $targetDir . $fileName;
        $valid = in_array(needle: $ext, haystack: ['jpg','jpeg','png','gif']);
        if ($valid && move_uploaded_file(from: $img['tmp_name'], to: $targetFile)) {
            $stmt2 = $mysqli->prepare(query: "UPDATE clients SET photo=? WHERE email=?");
            $stmt2->bind_param(types: 'ss', var: $fileName, vars: $email);
            $stmt2->execute();
            $msg = "Photo mise à jour !";
            $user['photo'] = $fileName;
        } else {
            $msg = "Format d'image invalide ou erreur upload.";
        }
    }
}

// Avatar à afficher
$avatar = !empty($user['photo']) && file_exists(filename: "../Public/assets/images/avatars/".$user['photo'])
    ? "Public/assets/images/avatars/".$user['photo']
    : "Public/assets/images/user-pp.png";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon compte client</title>
  <link rel="stylesheet" href="Public/assets/style.css">
</head>
<body>
<div class="account-wrap">
  <div class="account-panel">
    <form method="post" enctype="multipart/form-data">
      <div class="account-avatar">
        <img src="<?=htmlspecialchars($avatar)?>" class="profile-avatar-big" alt="Votre photo">
        <input type="file" name="photo" accept="image/*" id="avatarInput" style="display:none" onchange="this.form.submit()">
        <button type="button" class="btn-cta" onclick="document.getElementById('avatarInput').click()">Changer photo</button>
      </div>
      <div class="account-info">
        <div><b>Nom&nbsp;:</b> <?=htmlspecialchars(string: $user['nom'])?></div>
        <div><b>Email&nbsp;:</b> <?=htmlspecialchars(string: $user['email'])?></div>
        <div><b>Tél&nbsp;:</b> <?=htmlspecialchars(string: $user['tel'])?></div>
      </div>
      <?php if ($msg): ?><div class="alert"><?=$msg?></div><?php endif;?>
    </form>
  </div>
</div>
</body>
</html>
