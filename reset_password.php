<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = db();
$password = 'admin123';
// Silaker uses password_hash
$hash = password_hash($password, PASSWORD_DEFAULT);
$email = 'admin@esdm.kalselprov.go.id';

// Update user admin
$stmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->execute([$hash, $email]);

// Check if user exists
$check = $db->prepare("SELECT * FROM users WHERE email = ?");
$check->execute([$email]);
$user = $check->fetch();

if ($user) {
    echo "<h1>Reset Password SILAKER</h1>";
    echo "Password untuk user <b>$email</b> berhasil direset menjadi: <b>$password</b><br>";
    echo "Database: " . DB_NAME . "<br>";
} else {
    echo "<h1>Reset Password SILAKER</h1>";
    echo "User $email tidak ditemukan. Membuat user baru...<br>";
    // Create if not exists
    $stmt = $db->prepare("INSERT INTO users (nama_lengkap, email, password, role, instansi, status) VALUES (?, ?, ?, 'admin', 'Dinas ESDM', 'active')");
    $stmt->execute(['Administrator', $email, $hash]);
    echo "User admin dibuat dengan password: <b>$password</b><br>";
    echo "Database: " . DB_NAME . "<br>";
}
echo "<br><a href='login.php'>Ke Halaman Login</a>";
?>