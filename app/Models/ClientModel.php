<?php               
// app/Models/ClientModel.php
class ClientModel {
    public static function findByEmail($mysqli, $email) {
        $stmt = $mysqli->prepare("SELECT * FROM clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>