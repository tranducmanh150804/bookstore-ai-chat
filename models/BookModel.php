<?php
require_once BASE_PATH . 'config/database.php';

class BookModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllVisibleBooks($limit = null, $offset = 0) {
        $sql = "SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1 ORDER BY b.created_at DESC";
        if ($limit) $sql .= " LIMIT $offset, $limit";
        return $this->db->query($sql)->fetchAll();
    }

    public function getBookById($id) {
        $stmt = $this->db->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function searchByKeyword($keyword, $categoryId = null, $sort = 'newest') {
        $sql = "SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1";
        $params = [];
        if ($keyword) {
            $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)";
            $kw = "%{$keyword}%";
            $params = array_merge($params, [$kw, $kw, $kw]);
        }
        if ($categoryId) {
            $sql .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }
        switch ($sort) {
            case 'price_asc': $sql .= " ORDER BY b.price ASC"; break;
            case 'price_desc': $sql .= " ORDER BY b.price DESC"; break;
            case 'bestseller': $sql .= " ORDER BY b.stock ASC"; break;
            default: $sql .= " ORDER BY b.created_at DESC";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getByCategory($categoryId, $limit = null) {
        $sql = "SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1 AND b.category_id = ? ORDER BY b.created_at DESC";
        if ($limit) $sql .= " LIMIT $limit";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function getBooksByIds($ids) {
        if (empty($ids)) return [];
        $ids = array_values($ids); // reset keys
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        // FIELD() giữ đúng thứ tự ids truyền vào (thứ tự = mức độ phù hợp)
        $stmt = $this->db->prepare(
            "SELECT * FROM books WHERE id IN ($placeholders) AND status = 1
             ORDER BY FIELD(id, $placeholders)"
        );
        // Truyền $ids 2 lần: lần 1 cho IN(), lần 2 cho FIELD()
        $stmt->execute(array_merge($ids, $ids));
        return $stmt->fetchAll();
    }

    public function updateStock($id, $qty) {
        $stmt = $this->db->prepare("UPDATE books SET stock = stock - ? WHERE id = ? AND stock >= ?");
        return $stmt->execute([$qty, $id, $qty]);
    }

    /** Hoàn trả stock khi thanh toán thất bại */
    public function restoreStock($id, $qty) {
        $stmt = $this->db->prepare("UPDATE books SET stock = stock + ? WHERE id = ?");
        return $stmt->execute([$qty, $id]);
    }

    public function insertBook($data) {
        $stmt = $this->db->prepare("INSERT INTO books (category_id, title, author, price, stock, image, description, status) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$data['category_id'], $data['title'], $data['author'], $data['price'], $data['stock'], $data['image'] ?? null, $data['description'] ?? '']);
        return $this->db->lastInsertId();
    }

    public function updateBook($id, $data) {
        $sql = "UPDATE books SET category_id=?, title=?, author=?, price=?, stock=?, description=?";
        $params = [$data['category_id'], $data['title'], $data['author'], $data['price'], $data['stock'], $data['description'] ?? ''];
        if (isset($data['image'])) { $sql .= ", image=?"; $params[] = $data['image']; }
        $sql .= " WHERE id=?";
        $params[] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function deleteBook($id) {
        $stmt = $this->db->prepare("UPDATE books SET status = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleStatus($id) {
        $stmt = $this->db->prepare("UPDATE books SET status = IF(status = 1, 0, 1) WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function permanentDelete($id) {
        // Kiểm tra sách có trong đơn hàng không
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM order_details WHERE book_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // Không xóa được vì đã có đơn hàng
        }
        // Xóa liên kết keyword
        $stmt = $this->db->prepare("DELETE FROM book_keywords WHERE book_id = ?");
        $stmt->execute([$id]);
        // Xóa reviews
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE book_id = ?");
        $stmt->execute([$id]);
        // Xóa sách
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllBooks() {
        return $this->db->query("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.id DESC")->fetchAll();
    }

    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM books WHERE status = 1")->fetchColumn();
    }

    public function getTopSelling($limit = 5) {
        $stmt = $this->db->prepare("SELECT b.*, SUM(od.quantity) as total_sold FROM books b JOIN order_details od ON b.id = od.book_id JOIN orders o ON od.order_id = o.id WHERE o.order_status = 3 GROUP BY b.id ORDER BY total_sold DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getLowStock($threshold = 10) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE status = 1 AND stock <= ? ORDER BY stock ASC");
        $stmt->execute([$threshold]);
        return $stmt->fetchAll();
    }

    public function getAverageRating($bookId) {
        $stmt = $this->db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE book_id = ?");
        $stmt->execute([$bookId]);
        return $stmt->fetch();
    }

    /** Tìm sách theo tác giả (dùng cho chatbot) */
    public function searchByAuthor($authorName) {
        $stmt = $this->db->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1 AND b.author LIKE ? ORDER BY b.title");
        $stmt->execute(["%{$authorName}%"]);
        return $stmt->fetchAll();
    }

    /** Tìm sách theo tên chính xác hơn (dùng cho chatbot) */
    public function searchByTitle($title) {
        $stmt = $this->db->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1 AND b.title LIKE ? ORDER BY b.title");
        $stmt->execute(["%{$title}%"]);
        return $stmt->fetchAll();
    }

    /** Lấy tất cả tên tác giả duy nhất */
    public function getAllAuthors() {
        return $this->db->query("SELECT DISTINCT author FROM books WHERE status = 1 ORDER BY author")->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Tìm kiếm thông minh: search cả có dấu + không dấu
     * trong title, author, description, category name
     */
    public function searchSmart($query, $limit = 8) {
        // Tìm bằng text gốc (có dấu)
        $kw = "%{$query}%";
        $stmt = $this->db->prepare("
            SELECT DISTINCT b.*, c.name as category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            WHERE b.status = 1 AND (
                b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ? OR c.name LIKE ?
            )
            ORDER BY b.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$kw, $kw, $kw, $kw, $limit]);
        $results = $stmt->fetchAll();

        // Nếu không tìm thấy, thử bỏ dấu
        if (empty($results) && function_exists('removeAccents')) {
            $queryNoAccent = removeAccents(mb_strtolower($query, 'UTF-8'));
            if ($queryNoAccent !== mb_strtolower($query, 'UTF-8')) {
                $kw2 = "%{$queryNoAccent}%";
                // Lấy tất cả sách rồi filter ở PHP (vì MySQL không có hàm bỏ dấu)
                $all = $this->db->query("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1")->fetchAll();
                foreach ($all as $book) {
                    $titleNorm = removeAccents(mb_strtolower($book['title'], 'UTF-8'));
                    $authorNorm = removeAccents(mb_strtolower($book['author'], 'UTF-8'));
                    $descNorm = removeAccents(mb_strtolower($book['description'] ?? '', 'UTF-8'));
                    $catNorm = removeAccents(mb_strtolower($book['category_name'] ?? '', 'UTF-8'));
                    if (strpos($titleNorm, $queryNoAccent) !== false ||
                        strpos($authorNorm, $queryNoAccent) !== false ||
                        strpos($descNorm, $queryNoAccent) !== false ||
                        strpos($catNorm, $queryNoAccent) !== false) {
                        $results[] = $book;
                    }
                    if (count($results) >= $limit) break;
                }
            }
        }

        return $results;
    }

    /** Lấy sách mới nhất */
    public function getNewestBooks($limit = 5) {
        $stmt = $this->db->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.status = 1 ORDER BY b.created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
