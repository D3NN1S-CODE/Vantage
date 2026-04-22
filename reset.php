<?php
require_once 'config/db.php';
$password = 'password123';
$hash = password_hash($password, PASSWORD_BCRYPT);
$email = 'admin@vantage.com';

$stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
if ($stmt->execute([$hash, $email])) {
    echo "Password for $email has been reset to $password successfully.";
} else {
    echo "Failed to reset password.";
}
?>
