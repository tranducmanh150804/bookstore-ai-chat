<?php
/**
 * Tạo tài khoản Admin
 * URL: http://localhost/bookstore/install.php
 */

// Kết nối database
try {
    $pdo = new PDO("mysql:host=localhost;port=3306;dbname=bookstore_db;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("<h2>❌ Lỗi kết nối CSDL. Vui lòng import database.sql trước!</h2><p>" . $e->getMessage() . "</p>");
}

// Kiểm tra admin đã tồn tại chưa
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 1");
$adminCount = $stmt->fetchColumn();

if ($adminCount > 0) {
    echo "<h2>✅ Admin đã tồn tại. Không cần tạo lại.</h2>";
    echo "<p><a href='index.php'>← Về trang chủ</a></p>";
    exit;
}

// Tạo admin account
$adminPassword = password_hash('123456', PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, phone, address, password, role, status) VALUES (?, ?, ?, ?, ?, 1, 1)");
$stmt->execute(['Admin BookStore', 'admin@gmail.com', '0123456789', 'Thái Nguyên, Việt Nam', $adminPassword]);

echo "<h2>✅ Cài đặt thành công!</h2>";
echo "<p><strong>Tài khoản Admin:</strong></p>";
echo "<ul>";
echo "<li>Email: <code>admin@gmail.com</code></li>";
echo "<li>Mật khẩu: <code>123456</code></li>";
echo "</ul>";
echo "<p><a href='index.php?controller=user&action=login'>→ Đăng nhập ngay</a></p>";
