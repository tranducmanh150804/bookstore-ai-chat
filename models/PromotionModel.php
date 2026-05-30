<?php
require_once BASE_PATH . 'config/database.php';

class PromotionModel {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function validateCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE code = ? AND status = 1 AND quantity > 0 AND start_date <= NOW() AND end_date >= NOW()");
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    public function decreaseQuantity($id) {
        $stmt = $this->db->prepare("UPDATE promotions SET quantity = quantity - 1 WHERE id = ? AND quantity > 0");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM promotions ORDER BY id DESC")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO promotions (code, discount_value, quantity, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, 1)");
        return $stmt->execute([$data['code'], $data['discount_value'], $data['quantity'], $data['start_date'], $data['end_date']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE promotions SET code=?, discount_value=?, quantity=?, start_date=?, end_date=?, status=? WHERE id=?");
        return $stmt->execute([$data['code'], $data['discount_value'], $data['quantity'], $data['start_date'], $data['end_date'], $data['status'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("UPDATE promotions SET status = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Toggle trạng thái active/inactive, trả về trạng thái mới */
    public function toggleStatus($id) {
        $stmt = $this->db->prepare("UPDATE promotions SET status = IF(status = 1, 0, 1) WHERE id = ?");
        $stmt->execute([$id]);
        $stmt = $this->db->prepare("SELECT status FROM promotions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn();
    }

    /** Xóa vĩnh viễn mã khuyến mãi */
    public function hardDelete($id) {
        $stmt = $this->db->prepare("DELETE FROM promotions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
