<?php
/**
 * ChatbotController — Chatbot AI powered by Gemini API
 * Bảo mật: API key server-side, system prompt chống abuse
 * Tối ưu: context gọn, stateless, response nhanh
 */
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'models/BookModel.php';
require_once BASE_PATH . 'models/CategoryModel.php';
require_once BASE_PATH . 'models/PromotionModel.php';
require_once BASE_PATH . 'services/GeminiService.php';

class ChatbotController {
    private $db;
    private $bookModel;
    private $categoryModel;
    private $promotionModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->bookModel = new BookModel();
        $this->categoryModel = new CategoryModel();
        $this->promotionModel = new PromotionModel();
    }

    /**
     * API endpoint: POST /chatbot/ask
     * Nhận message → Query DB → Gọi Gemini → Trả JSON
     */
    public function askAction() {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['message' => 'Method not allowed', 'books' => []]);
            return;
        }

        // Kiểm tra chatbot có đang bật không
        if (!$this->isChatbotEnabled()) {
            echo json_encode([
                'message' => 'Chatbot AI hiện đang tạm ngưng hoạt động. Vui lòng quay lại sau! 🔧',
                'books' => []
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $message = trim($_POST['message'] ?? '');
        if (empty($message)) {
            echo json_encode(['message' => 'Vui lòng nhập câu hỏi! 😊', 'books' => []]);
            return;
        }

        // Rate limiting đơn giản (max 30 requests/phút/session)
        $this->checkRateLimit();

        // Lấy dữ liệu DB gọn nhất cho context
        $books = $this->getCompactBooks();
        $categories = $this->categoryModel->getAllCategories();
        $promotions = $this->getActivePromotions();

        // Gọi Gemini API
        $result = GeminiService::ask($message, $books, $categories, $promotions);

        // Lấy chi tiết sách nếu Gemini gợi ý
        $bookDetails = [];
        if (!empty($result['book_ids'])) {
            $bookDetails = $this->bookModel->getBooksByIds($result['book_ids']);
        }

        // Log vào chat_history
        $this->logChat($message, $result['text'], !empty($bookDetails));

        // Response
        echo json_encode([
            'message' => $result['text'],
            'books' => $bookDetails,
            'suggestions' => []
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Lấy danh sách sách compact (chỉ field cần thiết)
     */
    private function getCompactBooks() {
        $stmt = $this->db->query(
            "SELECT b.id, b.title, b.author, b.price, c.name as category_name 
             FROM books b 
             LEFT JOIN categories c ON b.category_id = c.id 
             WHERE b.status = 1 
             ORDER BY b.id"
        );
        return $stmt->fetchAll();
    }

    /**
     * Lấy khuyến mãi đang hoạt động
     */
    private function getActivePromotions() {
        $stmt = $this->db->query(
            "SELECT code, discount_value, quantity 
             FROM promotions 
             WHERE status = 1 AND quantity > 0 AND start_date <= NOW() AND end_date >= NOW()
             LIMIT 5"
        );
        return $stmt->fetchAll();
    }

    /**
     * Log chat vào database
     */
    private function logChat($userMessage, $botResponse, $wasHelpful) {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO chat_history (user_id, user_message, bot_response, is_helpful, created_at) 
                 VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->execute([
                currentUserId(),
                mb_substr($userMessage, 0, 500),
                mb_substr($botResponse, 0, 2000),
                $wasHelpful ? 1 : 0
            ]);
        } catch (Exception $e) {
            // Silent fail — không ảnh hưởng response
        }
    }

    /**
     * Rate limiting đơn giản bằng session
     */
    private function checkRateLimit() {
        $now = time();
        $key = 'chatbot_requests';

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'reset_at' => $now + 60];
        }

        if ($now > $_SESSION[$key]['reset_at']) {
            $_SESSION[$key] = ['count' => 0, 'reset_at' => $now + 60];
        }

        $_SESSION[$key]['count']++;

        if ($_SESSION[$key]['count'] > 30) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'message' => 'Bạn đang gửi quá nhanh. Vui lòng đợi 1 phút rồi thử lại! ⏳',
                'books' => []
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // ========== ADMIN ==========

    /**
     * Admin: Xem lịch sử chat + thống kê
     */
    public function adminViewHistoryAction() {
        requireAdmin();

        // Trạng thái chatbot
        $chatbotEnabled = $this->isChatbotEnabled();

        // Thống kê
        $stats = [
            'total' => $this->db->query("SELECT COUNT(*) FROM chat_history")->fetchColumn(),
            'helpful' => $this->db->query("SELECT COUNT(*) FROM chat_history WHERE is_helpful = 1")->fetchColumn(),
            'unanswered' => $this->db->query("SELECT COUNT(*) FROM chat_history WHERE is_helpful = 0")->fetchColumn(),
        ];

        // Lịch sử chat gần đây
        $stmt = $this->db->query(
            "SELECT ch.*, u.name as user_name 
             FROM chat_history ch 
             LEFT JOIN users u ON ch.user_id = u.id 
             ORDER BY ch.created_at DESC 
             LIMIT 100"
        );
        $history = $stmt->fetchAll();

        // Render
        $controller = 'chatbot';
        $action = 'adminViewHistory';
        $pageTitle = 'Quản lý Chatbot AI';

        ob_start();
        include BASE_PATH . 'views/admin/chatbot.php';
        $content = ob_get_clean();
        include BASE_PATH . 'views/layouts/admin_layout.php';
        echo $content;
    }

    /**
     * Admin: Xóa lịch sử chat
     */
    public function adminClearHistoryAction() {
        requireAdmin();
        $this->db->exec("DELETE FROM chat_history");
        setFlash('success', 'Đã xóa toàn bộ lịch sử chat.');
        redirect('index.php?controller=chatbot&action=adminViewHistory');
    }

    /**
     * Admin: Bật/Tắt chatbot
     */
    public function adminToggleChatbotAction() {
        requireAdmin();
        $current = $this->isChatbotEnabled();
        $newValue = $current ? '0' : '1';
        $stmt = $this->db->prepare(
            "INSERT INTO settings (setting_key, setting_value) VALUES ('chatbot_enabled', ?) 
             ON DUPLICATE KEY UPDATE setting_value = ?"
        );
        $stmt->execute([$newValue, $newValue]);
        setFlash('success', $newValue === '1' ? 'Đã BẬT Chatbot AI ✅' : 'Đã TẮT Chatbot AI ❌');
        redirect('index.php?controller=chatbot&action=adminViewHistory');
    }

    /**
     * Kiểm tra chatbot có đang bật không
     */
    private function isChatbotEnabled() {
        $stmt = $this->db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'chatbot_enabled'");
        $stmt->execute();
        $val = $stmt->fetchColumn();
        return $val === false || $val === '1'; // Mặc định bật nếu chưa có setting
    }
}
