<?php
require_once BASE_PATH . 'config/database.php';

class ReviewModel {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function checkCanReview($userId, $orderId, $bookId) {
        // Check if already reviewed
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM reviews WHERE user_id = ? AND order_id = ? AND book_id = ?");
        $stmt->execute([$userId, $orderId, $bookId]);
        if ($stmt->fetchColumn() > 0) return false;
        // Check if order is delivered
        $stmt = $this->db->prepare("SELECT order_status FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();
        return $order && $order['order_status'] == 3;
    }

    public function insertReview($data) {
        $stmt = $this->db->prepare("INSERT INTO reviews (user_id, book_id, order_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$data['user_id'], $data['book_id'], $data['order_id'], $data['rating'], $data['comment']]);
    }

    public function getReviewsByBook($bookId) {
        $stmt = $this->db->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.book_id = ? ORDER BY r.created_at DESC");
        $stmt->execute([$bookId]);
        return $stmt->fetchAll();
    }
}
