<?php
require_once BASE_PATH . 'config/database.php';

class OrderModel
{
    private $db;
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insertOrder($data)
    {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, promo_id, total_amount, payment_method, payment_status, order_status, shipping_address) VALUES (?, ?, ?, ?, ?, 0, ?)");
        $stmt->execute([$data['user_id'], $data['promo_id'], $data['total_amount'], $data['payment_method'], $data['payment_status'] ?? 0, $data['shipping_address']]);
        return $this->db->lastInsertId();
    }

    public function updatePaymentStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function updateOrderStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getOrdersByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getOrderById($id)
    {
        $stmt = $this->db->prepare("SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllOrders($status = null)
    {
        $sql = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id";
        $params = [];
        if ($status !== null) {
            $sql .= " WHERE o.order_status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY o.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getCompletedOrdersByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? AND order_status = 3 ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function countByStatus($status)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders WHERE order_status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    }

    public function getTotalRevenue()
    {
        return $this->db->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status = 3")->fetchColumn();
    }

    public function getMonthlyRevenue($months = 6)
    {
        $stmt = $this->db->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue, COUNT(*) as orders FROM orders WHERE order_status = 3 AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH) GROUP BY month ORDER BY month");
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    /** Doanh thu theo ngày trong khoảng thời gian */
    public function getDailyRevenue($dateFrom, $dateTo)
    {
        $stmt = $this->db->prepare("
            SELECT DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders 
            FROM orders 
            WHERE order_status = 3 AND DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at) 
            ORDER BY date
        ");
        $stmt->execute([$dateFrom, $dateTo]);
        return $stmt->fetchAll();
    }

    /** Doanh thu theo tháng trong khoảng thời gian */
    public function getMonthlyRevenueByRange($dateFrom, $dateTo)
    {
        $stmt = $this->db->prepare("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue, COUNT(*) as orders 
            FROM orders 
            WHERE order_status = 3 AND DATE(created_at) BETWEEN ? AND ?
            GROUP BY month 
            ORDER BY month
        ");
        $stmt->execute([$dateFrom, $dateTo]);
        return $stmt->fetchAll();
    }

    /** Tổng doanh thu trong khoảng thời gian */
    public function getRevenueByRange($dateFrom, $dateTo)
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(total_amount), 0) as total_revenue, 
                   COUNT(*) as total_orders
            FROM orders 
            WHERE order_status = 3 AND DATE(created_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$dateFrom, $dateTo]);
        return $stmt->fetch();
    }

    /** Đếm đơn hàng theo trạng thái trong khoảng thời gian */
    public function countByStatusAndRange($status, $dateFrom, $dateTo)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM orders 
            WHERE order_status = ? AND DATE(created_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$status, $dateFrom, $dateTo]);
        return $stmt->fetchColumn();
    }

    /** Top sách bán chạy trong khoảng thời gian */
    public function getTopSellingByRange($dateFrom, $dateTo, $limit = 10)
    {
        $stmt = $this->db->prepare("
            SELECT b.id, b.title, b.author, b.price, b.image, SUM(od.quantity) as total_sold,
                   SUM(od.quantity * od.price) as total_revenue
            FROM books b 
            JOIN order_details od ON b.id = od.book_id 
            JOIN orders o ON od.order_id = o.id 
            WHERE o.order_status = 3 AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY b.id ORDER BY total_sold DESC LIMIT ?
        ");
        $stmt->execute([$dateFrom, $dateTo, $limit]);
        return $stmt->fetchAll();
    }

    /** Doanh thu theo danh mục trong khoảng thời gian */
    public function getRevenueByCategoryRange($dateFrom, $dateTo)
    {
        $stmt = $this->db->prepare("
            SELECT c.name as category_name, SUM(od.quantity * od.price) as revenue, SUM(od.quantity) as total_sold
            FROM orders o
            JOIN order_details od ON o.id = od.order_id
            JOIN books b ON od.book_id = b.id
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE o.order_status = 3 AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY c.id
            ORDER BY revenue DESC
        ");
        $stmt->execute([$dateFrom, $dateTo]);
        return $stmt->fetchAll();
    }
}
