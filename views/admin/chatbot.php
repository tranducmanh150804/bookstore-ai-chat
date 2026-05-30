<div class="admin-header">
    <h2><i class="fas fa-robot"></i> Quản lý Chatbot AI</h2>
    <div style="display:flex;align-items:center;gap:12px;">
        <span class="badge <?= $chatbotEnabled ? 'badge-success' : 'badge-danger' ?>" style="font-size:.85rem;padding:6px 14px;">
            <i class="fas fa-plug"></i> Gemini API — <?= $chatbotEnabled ? 'Đang hoạt động' : 'Đã tắt' ?>
        </span>
        <a href="<?= url('chatbot','adminToggleChatbot') ?>" 
           class="btn <?= $chatbotEnabled ? 'btn-danger' : 'btn-primary' ?> btn-sm"
           data-confirm="<?= $chatbotEnabled ? 'Tắt Chatbot AI? Người dùng sẽ không thể chat.' : 'Bật Chatbot AI?' ?>"
           style="min-width:120px;">
            <i class="fas fa-<?= $chatbotEnabled ? 'power-off' : 'play' ?>"></i>
            <?= $chatbotEnabled ? 'Tắt Chatbot' : 'Bật Chatbot' ?>
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-comments"></i></div><div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Tổng câu hỏi</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-thumbs-up"></i></div><div><div class="stat-value"><?= $stats['helpful'] ?></div><div class="stat-label">Phản hồi tốt</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-question-circle"></i></div><div><div class="stat-value"><?= $stats['unanswered'] ?></div><div class="stat-label">Chưa trả lời được</div></div></div>
</div>

<!-- Actions -->
<div class="card" style="padding:16px 20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <div>
        <h3 style="margin:0"><i class="fas fa-history"></i> Lịch sử chat gần đây</h3>
        <p style="margin:4px 0 0;font-size:.85rem;color:var(--text-light)">Hiển thị 100 cuộc hội thoại gần nhất</p>
    </div>
    <a href="<?= url('chatbot','adminClearHistory') ?>" class="btn btn-danger btn-sm" data-confirm="Xóa TOÀN BỘ lịch sử chat?">
        <i class="fas fa-trash"></i> Xóa lịch sử
    </a>
</div>

<!-- Chat History Table -->
<div class="card" style="padding:20px">
    <div style="max-height:600px;overflow-y:auto">
        <table>
            <thead>
                <tr>
                    <th style="width:120px">Người dùng</th>
                    <th>Câu hỏi</th>
                    <th>Bot trả lời</th>
                    <th style="width:60px">Kết quả</th>
                    <th style="width:100px">Thời gian</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($history)): ?>
                <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-light)">
                    <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:8px;display:block"></i>
                    Chưa có lịch sử chat nào
                </td></tr>
            <?php else: ?>
                <?php foreach($history as $h): ?>
                <tr>
                    <td>
                        <span style="font-weight:500"><?= sanitize($h['user_name'] ?? 'Khách') ?></span>
                    </td>
                    <td style="max-width:250px">
                        <div style="background:var(--primary-light);padding:6px 10px;border-radius:8px;font-size:.85rem;">
                            <?= truncateText(sanitize($h['user_message']), 80) ?>
                        </div>
                    </td>
                    <td style="max-width:300px">
                        <div style="font-size:.85rem;color:var(--text-secondary)">
                            <?= truncateText(sanitize($h['bot_response']), 100) ?>
                        </div>
                    </td>
                    <td style="text-align:center">
                        <?php if ($h['is_helpful']): ?>
                            <span class="badge badge-success"><i class="fas fa-check"></i></span>
                        <?php else: ?>
                            <span class="badge badge-warning"><i class="fas fa-minus"></i></span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.8rem;color:var(--text-light)">
                        <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
