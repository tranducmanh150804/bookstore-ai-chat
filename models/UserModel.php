<?php
require_once BASE_PATH . 'config/database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function checkLogin($email, $password) {
        $user = $this->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] == 0) return ['error' => 'Tài khoản đã bị khóa.'];
            return $user;
        }
        return null;
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, phone, address, password, role, status) VALUES (?, ?, ?, ?, ?, 0, 1)");
        return $stmt->execute([
            $data['name'], $data['email'], $data['phone'] ?? null,
            $data['address'] ?? null, password_hash($data['password'], PASSWORD_BCRYPT)
        ]);
    }

    public function update($id, $data) {
        $fields = []; $values = [];
        foreach (['name', 'phone', 'address'] as $f) {
            if (isset($data[$f])) { $fields[] = "$f = ?"; $values[] = $data[$f]; }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $this->db->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public function updatePassword($id, $newPassword) {
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public function banUser($id) {
        $stmt = $this->db->prepare("UPDATE users SET status = IF(status=1, 0, 1) WHERE id = ? AND role = 0");
        return $stmt->execute([$id]);
    }

    public function getAllCustomers() {
        $stmt = $this->db->query("SELECT * FROM users WHERE role = 0 ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM users WHERE role = 0")->fetchColumn();
    }

    /** Xóa tài khoản người dùng (chỉ cho phép xóa role = 0) */
    public function deleteUser($id) {
        // Không cho phép xóa admin
        $user = $this->getById($id);
        if (!$user || $user['role'] == 1) return false;
        
        // Xóa dữ liệu liên quan
        $this->db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM notifications WHERE user_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM reviews WHERE user_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM chat_history WHERE user_id = ?")->execute([$id]);
        
        // Xóa user
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role = 0");
        return $stmt->execute([$id]);
    }
}
