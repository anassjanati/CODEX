<?php
class AdminModel {
    public static function findByEmail($mysqli, $email) {
        $stmt = $mysqli->prepare("SELECT * FROM administrateurs WHERE email=? AND statut=1 LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
