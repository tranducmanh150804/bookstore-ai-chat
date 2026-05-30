<div class="container mt-3">
    <div class="text-center" style="padding:48px 0">
        <i class="fas fa-check-circle" style="font-size:4rem;color:var(--success);margin-bottom:16px;display:block"></i>
        <h1>Đặt hàng thành công! 🎉</h1>
        <p style="color:var(--text-secondary);margin:12px 0">Mã đơn hàng: <strong>#<?= $order['id'] ?? '' ?></strong></p>
        <p style="color:var(--text-secondary)">Cảm ơn bạn đã mua sách tại BookStore!</p>
        <div class="d-flex gap-1 justify-center mt-3" style="justify-content:center">
            <a href="<?= url('order', 'myOrders') ?>" class="btn btn-primary"><i class="fas fa-box"></i> Xem đơn hàng</a>
            <a href="<?= url('book', 'home') ?>" class="btn btn-outline">Tiếp tục mua sắm</a>
        </div>
    </div>
</div>