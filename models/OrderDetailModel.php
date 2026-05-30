<?php
require_once BASE_PATH . 'config/database.php';

class OrderDetailModel {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function insertDetails($orderId, $cartItems) {
        $stmt = $this->db->prepare("INSERT INTO order_details (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cartItems as $item) {
            $stmt->execute([$orderId, $item['book_id'], $item['quantity'], $item['price']]);
        }
        return true;
    }

    public function getDetailsByOrder($orderId) {
        $stmt = $this->db->prepare("SELECT od.*, b.title, b.author, b.image FROM order_details od JOIN books b ON od.book_id = b.id WHERE od.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
