<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-box"></i> <?= isset($isHistory) ? 'Lịch sử mua hàng' : 'Đơn hàng của tôi' ?></h1>
    <?php if (empty($orders)): ?>
        <div class="text-center" style="padding:48px 0"><p style="color:var(--text-secondary)">Chưa có đơn hàng nào.</p><a href="<?= url('book', 'search') ?>" class="btn btn-primary mt-2">Mua sắm ngay</a></div>
    <?php else: ?>
        <div class="card"><div class="table-responsive">
            <table>
                <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order):
                    $status = getOrderStatusLabel($order['order_status']);
                    $payment = getPaymentStatusLabel($order['payment_status']);
                ?>
                    <tr>
                        <td><strong>#<?= $order['id'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                        <td><span class="badge <?= $payment['class'] ?>"><?= $payment['text'] ?></span></td>
                        <td><span class="badge <?= $status['class'] ?>"><?= $status['text'] ?></span></td>
                        <td>
                            <a href="<?= url('order', 'orderDetail', ['id' => $order['id']]) ?>" class="btn btn-sm btn-secondary">Chi tiết</a>
                            <?php if ($order['order_status'] == 0): ?>
                                <form method="POST" style="display:inline"><input type="hidden" name="cancel_order" value="<?= $order['id'] ?>"><button type="submit" class="btn btn-sm btn-danger" data-confirm="Bạn có chắc muốn hủy đơn hàng này?">Hủy</button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    <?php endif; ?>
</div>
