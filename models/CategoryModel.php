<?php
require_once BASE_PATH . 'config/database.php';

class CategoryModel {
    private $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllCategories() {
        return $this->db->query("SELECT c.*, COUNT(b.id) as book_count FROM categories c LEFT JOIN books b ON c.id = b.category_id AND b.status = 1 GROUP BY c.id ORDER BY c.name")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        return $stmt->execute([$data['name'], $data['description'] ?? '']);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['description'] ?? '', $id]);
    }

    public function delete($id) {
        // Check if category has books
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM books WHERE category_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) return false;
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Tìm danh mục theo tên (dùng cho chatbot) */
    public function searchByName($name) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE name LIKE ?");
        $stmt->execute(["%{$name}%"]);
        return $stmt->fetchAll();
    }
}
