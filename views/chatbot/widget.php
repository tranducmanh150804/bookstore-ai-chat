<?php
// Chatbot Widget - Chỉ hiển thị khi admin BẬT chatbot
$chatbotOn = true; // Mặc định bật
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'chatbot_enabled'");
    $stmt->execute();
    $val = $stmt->fetchColumn();
    if ($val !== false) $chatbotOn = ($val === '1');
} catch (Exception $e) { /* silent */ }

if (!$chatbotOn) return; // Không render gì nếu chatbot tắt
?>

<!-- Chatbot Toggle Button -->
<button class="chatbot-toggle" id="chatbot-toggle" title="Chat với AI">
    <i class="fas fa-comments"></i>
</button>

<!-- Chatbot Window -->
<div class="chatbot-window" id="chatbot-window">
    <div class="chatbot-header">
        <h4><span class="status"></span> BookStore AI</h4>
        <button class="chatbot-close" id="chatbot-close"><i class="fas fa-times"></i></button>
    </div>
    <div class="chatbot-messages" id="chatbot-messages">
        <div class="chat-bubble bot">
            Xin chào! 👋 Tôi là trợ lý AI của BookStore.<br>
            Bạn muốn tìm sách gì hôm nay? 😊
        </div>
        <div class="chat-quick-actions">
            <button class="chat-quick-btn" data-msg="Sách bán chạy nhất">🔥 Sách bán chạy</button>
            <button class="chat-quick-btn" data-msg="Sách mới nhất">🆕 Sách mới</button>
            <button class="chat-quick-btn" data-msg="Xem danh mục sách">📂 Thể loại</button>
        </div>
    </div>
    <div class="chatbot-input">
        <input type="text" id="chatbot-input" placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
        <button id="chatbot-send"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>
