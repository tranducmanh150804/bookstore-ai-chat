<?php
require_once BASE_PATH . 'config/database.php';

class NotificationModel {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    /** Tạo thông báo mới */
    public function create($userId, $title, $message, $type = 'info', $icon = 'fa-bell', $link = null) {
        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, title, message, type, icon, link) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $title, $message, $type, $icon, $link]);
    }

    /** Lấy thông báo theo user (mới nhất trước) */
    public function getByUser($userId, $limit = 20) {
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    /** Đếm thông báo chưa đọc */
    public function countUnread($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    /** Đánh dấu đã đọc 1 thông báo */
    public function markAsRead($id, $userId) {
        $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?")->execute([$id, $userId]);
    }

    /** Đánh dấu tất cả đã đọc */
    public function markAllAsRead($userId) {
        $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0")->execute([$userId]);
    }

    // ===== Các hàm tạo thông báo sự kiện cụ thể =====

    /** Đặt hàng thành công */
    public static function notifyOrderPlaced($userId, $orderId, $total) {
        $model = new self();
        $model->create($userId, 'Đặt hàng thành công! 🎉',
            'Đơn hàng #' . $orderId . ' (' . number_format($total, 0, ',', '.') . 'đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!',
            'success', 'fa-check-circle',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Đơn hàng được duyệt */
    public static function notifyOrderApproved($userId, $orderId) {
        $model = new self();
        $model->create($userId, 'Đơn hàng đã được duyệt ✅',
            'Đơn hàng #' . $orderId . ' đã được xác nhận và đang chuẩn bị giao.',
            'info', 'fa-clipboard-check',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Đơn hàng đang giao */
    public static function notifyOrderShipping($userId, $orderId) {
        $model = new self();
        $model->create($userId, 'Đơn hàng đang được giao 🚚',
            'Đơn hàng #' . $orderId . ' đang trên đường giao đến bạn. Hãy chú ý điện thoại nhé!',
            'primary', 'fa-truck',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Đơn hàng đã giao */
    public static function notifyOrderDelivered($userId, $orderId) {
        $model = new self();
        $model->create($userId, 'Đã giao hàng thành công 📦',
            'Đơn hàng #' . $orderId . ' đã giao thành công. Cảm ơn bạn đã tin tưởng BookStore!',
            'success', 'fa-box-open',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Đơn hàng bị hủy */
    public static function notifyOrderCancelled($userId, $orderId) {
        $model = new self();
        $model->create($userId, 'Đơn hàng đã bị hủy ❌',
            'Đơn hàng #' . $orderId . ' đã bị hủy. Nếu cần hỗ trợ, vui lòng liên hệ chúng tôi.',
            'danger', 'fa-times-circle',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Thanh toán VNPay thành công */
    public static function notifyPaymentSuccess($userId, $orderId) {
        $model = new self();
        $model->create($userId, 'Thanh toán thành công 💳',
            'Đơn hàng #' . $orderId . ' đã được thanh toán qua VNPay thành công.',
            'success', 'fa-credit-card',
            'index.php?controller=order&action=orderDetail&id=' . $orderId);
    }

    /** Chào mừng thành viên mới */
    public static function notifyWelcome($userId) {
        $model = new self();
        $model->create($userId, 'Chào mừng đến BookStore! 📚',
            'Cảm ơn bạn đã đăng ký tài khoản. Hãy khám phá kho sách phong phú và thử chatbot AI nhé!',
            'info', 'fa-hand-sparkles', 
            'index.php?controller=book&action=home');
    }
}
