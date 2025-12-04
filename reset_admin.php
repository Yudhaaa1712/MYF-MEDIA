<?php
require_once 'config/database.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // 1. Pastikan tabel users ada
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Cek apakah user admin sudah ada
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // 3. Jika ada, update passwordnya
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hash, $username]);
        echo "<div style='font-family: sans-serif; padding: 20px; background: #d1fae5; color: #065f46; border-radius: 8px; max-width: 500px; margin: 50px auto; text-align: center;'>
                <h2 style='margin-top:0'>Sukses!</h2>
                <p>Password untuk user <strong>$username</strong> berhasil di-reset.</p>
                <p>Password baru: <strong>$password</strong></p>
                <a href='admin/login.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #059669; color: white; text-decoration: none; border-radius: 5px;'>Login Sekarang</a>
              </div>";
    } else {
        // 4. Jika tidak ada, buat user baru
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo "<div style='font-family: sans-serif; padding: 20px; background: #d1fae5; color: #065f46; border-radius: 8px; max-width: 500px; margin: 50px auto; text-align: center;'>
                <h2 style='margin-top:0'>Sukses!</h2>
                <p>User <strong>$username</strong> berhasil dibuat.</p>
                <p>Password: <strong>$password</strong></p>
                <a href='admin/login.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #059669; color: white; text-decoration: none; border-radius: 5px;'>Login Sekarang</a>
              </div>";
    }
} catch (PDOException $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #991b1b; border-radius: 8px; max-width: 500px; margin: 50px auto; text-align: center;'>
            <h2 style='margin-top:0'>Error</h2>
            <p>Gagal mereset password: " . htmlspecialchars($e->getMessage()) . "</p>
          </div>";
}
?>
