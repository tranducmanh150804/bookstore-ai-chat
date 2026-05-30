<?php $status = getOrderStatusLabel($order['order_status']); $payment = getPaymentStatusLabel($order['payment_status']); ?>
<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-receipt"></i> Đơn hàng #<?= $order['id'] ?></h1>
    <div class="d-flex gap-2 flex-wrap">
        <div class="card" style="flex:1;min-width:300px;padding:20px">
            <h3 class="mb-2">Thông tin đơn hàng</h3>
            <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
            <p><strong>Trạng thái:</strong> <span class="badge <?= $status['class'] ?>"><?= $status['text'] ?></span></p>
            <p><strong>Thanh toán:</strong> <?= $order['payment_method'] ?> - <span class="badge <?= $payment['class'] ?>"><?= $payment['text'] ?></span></p>
            <p><strong>Địa chỉ:</strong> <?= sanitize($order['shipping_address']) ?></p>
            <p style="font-size:1.2rem;font-weight:700;color:var(--primary-dark);margin-top:12px">Tổng: <?= formatPrice($order['total_amount']) ?></p>
        </div>
    </div>
    <div class="card mt-2"><div class="table-responsive">
        <table>
            <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th>
            <?php if ($order['order_status'] == 3): ?><th>Đánh giá</th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php
            require_once BASE_PATH . 'models/ReviewModel.php';
            $reviewModel = new ReviewModel();
            foreach ($items as $item):
            ?>
                <tr>
                    <td class="d-flex gap-1 align-center">
                        <img src="<?= BASE_URL ?>public/uploads/<?= $item['image'] ?>" style="width:45px;height:60px;object-fit:cover;border-radius:4px" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                        <div><div style="font-weight:600;font-size:.88rem"><?= sanitize($item['title']) ?></div><div style="font-size:.78rem;color:var(--text-secondary)"><?= sanitize($item['author']) ?></div></div>
                    </td>
                    <td><?= formatPrice($item['price']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong></td>
                    <?php if ($order['order_status'] == 3): ?>
                        <td>
                            <?php if (isLoggedIn() && $reviewModel->checkCanReview(currentUserId(), $order['id'], $item['book_id'])): ?>
                                <button class="btn btn-sm btn-secondary" onclick="openReview(<?= $order['id'] ?>, <?= $item['book_id'] ?>)"><i class="fas fa-star"></i> Đánh giá</button>
                            <?php else: ?>
                                <span class="badge badge-success"><i class="fas fa-check"></i> Đã đánh giá</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div></div>
</div>
<!-- Review Modal -->
<div class="modal-overlay" id="review-modal">
    <div class="modal">
        <h3><i class="fas fa-star"></i> Đánh giá sản phẩm</h3>
        <form method="POST" action="<?= url('review', 'submit') ?>">
            <input type="hidden" name="order_id" id="review-order-id">
            <input type="hidden" name="book_id" id="review-book-id">
            <div class="form-group">
                <label>Số sao</label>
                <div class="star-input" id="star-input">
                    <?php for($i=1;$i<=5;$i++): ?><i class="fas fa-star empty" data-rating="<?= $i ?>" onclick="setRating(<?= $i ?>)"></i><?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating-value" required>
            </div>
            <div class="form-group"><label>Bình luận</label><textarea name="comment" class="form-control" placeholder="Chia sẻ cảm nhận của bạn..."></textarea></div>
            <div class="d-flex gap-1"><button type="submit" class="btn btn-primary">Gửi đánh giá</button><button type="button" class="btn btn-outline" onclick="document.getElementById('review-modal').classList.remove('active')">Hủy</button></div>
        </form>
    </div>
</div>
<script>
function openReview(orderId, bookId) { document.getElementById('review-order-id').value=orderId; document.getElementById('review-book-id').value=bookId; document.getElementById('review-modal').classList.add('active'); }
function setRating(r) { document.getElementById('rating-value').value=r; document.querySelectorAll('#star-input i').forEach((s,i)=>{s.classList.toggle('empty',i>=r);s.classList.toggle('active',i<r);}); }
</script>
