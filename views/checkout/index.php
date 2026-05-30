<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-credit-card"></i> Thanh toán</h1>
    <form method="POST" action="<?= url('order', 'checkout') ?>">
        <div class="checkout-grid">
            <div>
                <div class="card" style="padding:24px;margin-bottom:24px">
                    <h3 class="mb-2"><i class="fas fa-map-marker-alt"></i> Thông tin giao hàng</h3>
                    <div class="form-group">
                        <label>Họ tên *</label>
                        <input type="text" name="shipping_name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại *</label>
                        <input type="text" name="shipping_phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>" required placeholder="Nhập số điện thoại">
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ giao hàng *</label>
                        <textarea name="shipping_address" class="form-control" required placeholder="Nhập địa chỉ giao hàng chi tiết"><?= sanitize($user['address'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="card" style="padding:24px">
                    <h3 class="mb-2"><i class="fas fa-wallet"></i> Phương thức thanh toán</h3>
                    <div class="payment-methods">
                        <label class="payment-option selected">
                            <input type="radio" name="payment_method" value="COD" checked> 
                            <i class="fas fa-money-bill-wave" style="font-size:1.2rem;color:var(--success)"></i>
                            <div><strong>Thanh toán khi nhận hàng (COD)</strong><br><span style="font-size:.82rem;color:var(--text-secondary)">Trả tiền mặt khi nhận sách</span></div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="VNPay">
                            <i class="fas fa-credit-card" style="font-size:1.2rem;color:var(--info)"></i>
                            <div><strong>VNPay</strong><br><span style="font-size:.82rem;color:var(--text-secondary)">Thanh toán online qua VNPay</span></div>
                        </label>
                    </div>
                </div>
            </div>
            <div class="order-summary">
                <h3 class="mb-2"><i class="fas fa-receipt"></i> Đơn hàng</h3>
                <?php
                    // Dùng checkout_cart (sản phẩm đã chọn) thay vì toàn bộ giỏ
                    $checkoutItems = $_SESSION['checkout_cart'] ?? $cart;
                    $checkoutTotal = 0;
                    foreach ($checkoutItems as $item) {
                        $checkoutTotal += $item['price'] * $item['quantity'];
                    }
                ?>
                <?php foreach ($checkoutItems as $item): ?>
                    <div class="d-flex justify-between align-center mb-1" style="font-size:.88rem">
                        <span><?= truncateText(sanitize($item['title']), 30) ?> x<?= $item['quantity'] ?></span>
                        <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
                    </div>
                <?php endforeach; ?>
                <hr style="margin:16px 0;border-color:var(--border)">
                <!-- Promo code -->
                <div class="d-flex gap-1 mb-2">
                    <input type="text" id="promo-code" class="form-control" placeholder="Mã khuyến mãi" style="font-size:.85rem">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="applyPromo()">Áp dụng</button>
                </div>
                <div id="promo-result" class="mb-1"></div>
                <div class="d-flex justify-between mb-1"><span>Tạm tính:</span><span><?= formatPrice($checkoutTotal) ?></span></div>
                <div class="d-flex justify-between mb-1" id="discount-row" style="display:none"><span>Giảm giá:</span><span id="discount-amount">-0đ</span></div>
                <hr style="margin:12px 0;border-color:var(--border)">
                <div class="d-flex justify-between" style="font-size:1.2rem;font-weight:700">
                    <span>Tổng cộng:</span><span id="final-total" style="color:var(--primary-dark)"><?= formatPrice($checkoutTotal) ?></span>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg mt-3"><i class="fas fa-check-circle"></i> Đặt hàng</button>
            </div>
        </div>
    </form>
</div>
<script>
document.querySelectorAll('.payment-option').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
    });
});
function applyPromo() {
    const code = document.getElementById('promo-code').value.trim();
    if (!code) return;
    const fd = new FormData(); fd.append('code', code);
    fetch(BASE_URL+'index.php?controller=order&action=applyPromo',{method:'POST',body:fd})
    .then(r=>r.json()).then(data => {
        const el = document.getElementById('promo-result');
        if (data.status === 'success') {
            el.innerHTML = '<span style="color:var(--success);font-size:.85rem"><i class="fas fa-check"></i> '+data.message+'</span>';
            document.getElementById('discount-row').style.display = 'flex';
            document.getElementById('discount-amount').textContent = '-'+formatPrice(data.discount);
            const total = <?= $checkoutTotal ?> - data.discount;
            document.getElementById('final-total').textContent = formatPrice(Math.max(0,total));
        } else {
            el.innerHTML = '<span style="color:var(--danger);font-size:.85rem"><i class="fas fa-times"></i> '+data.message+'</span>';
        }
    });
}
</script>
