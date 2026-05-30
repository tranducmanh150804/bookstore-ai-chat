<?php
require_once BASE_PATH . 'config/database.php';

class CartModel {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    /** Lấy tất cả sản phẩm trong giỏ của user */
    public function getCartByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT c.*, b.title, b.author, b.price, b.image, b.stock 
            FROM cart c JOIN books b ON c.book_id = b.id 
            WHERE c.user_id = ? ORDER BY c.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Thêm hoặc cập nhật sản phẩm trong giỏ */
    public function addItem($userId, $bookId, $quantity = 1) {
        $stmt = $this->db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$userId, $bookId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            $this->db->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
        } else {
            $this->db->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)")
                ->execute([$userId, $bookId, $quantity]);
        }
    }

    /** Cập nhật số lượng */
    public function updateQuantity($userId, $bookId, $quantity) {
        if ($quantity <= 0) {
            return $this->removeItem($userId, $bookId);
        }
        $this->db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?")
            ->execute([$quantity, $userId, $bookId]);
    }

    /** Xóa sản phẩm khỏi giỏ */
    public function removeItem($userId, $bookId) {
        $this->db->prepare("DELETE FROM cart WHERE user_id = ? AND book_id = ?")->execute([$userId, $bookId]);
    }

    /** Xóa toàn bộ giỏ hàng */
    public function clearCart($userId) {
        $this->db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);
    }

    /** Đồng bộ session cart vào DB (khi đăng nhập) */
    public function syncFromSession($userId, $sessionCart) {
        if (empty($sessionCart)) return;
        foreach ($sessionCart as $bookId => $item) {
            $this->addItem($userId, $bookId, $item['quantity']);
        }
    }

    /** Load giỏ hàng từ DB vào session */
    public function loadToSession($userId) {
        $items = $this->getCartByUser($userId);
        $cart = [];
        foreach ($items as $item) {
            $cart[$item['book_id']] = [
                'book_id' => $item['book_id'],
                'title' => $item['title'],
                'author' => $item['author'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => min($item['quantity'], $item['stock'])
            ];
        }
        $_SESSION['cart'] = $cart;
    }

    /** Lưu session cart vào DB (khi đăng xuất) */
    public function saveFromSession($userId) {
        if (empty($_SESSION['cart'])) return;
        // Xóa cart cũ trong DB
        $this->clearCart($userId);
        foreach ($_SESSION['cart'] as $bookId => $item) {
            try {
                // Kiểm tra sách còn tồn tại không
                $check = $this->db->prepare("SELECT id FROM books WHERE id = ?");
                $check->execute([$bookId]);
                if ($check->fetch()) {
                    $this->db->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)")
                        ->execute([$userId, $bookId, $item['quantity']]);
                }
            } catch (Exception $e) {
                // Bỏ qua nếu không insert được
                continue;
            }
        }
    }
}
