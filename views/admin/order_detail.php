<?php $st = getOrderStatusLabel($order['order_status']); $pt = getPaymentStatusLabel($order['payment_status']); ?>
<div class="admin-header"><h2><i class="fas fa-receipt"></i> Đơn hàng #<?= $order['id'] ?></h2><a href="<?= url('order','adminOrders') ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Quay lại</a></div>
<div class="d-flex gap-2 flex-wrap mb-2">
    <div class="card" style="flex:1;padding:20px">
        <h3 class="mb-1">Thông tin đơn</h3>
        <p><strong>Trạng thái:</strong> <span class="badge <?= $st['class'] ?>"><?= $st['text'] ?></span></p>
        <p><strong>Thanh toán:</strong> <?= $order['payment_method'] ?> - <span class="badge <?= $pt['class'] ?>"><?= $pt['text'] ?></span></p>
        <p><strong>Tổng tiền:</strong> <span style="font-size:1.2rem;font-weight:700;color:var(--primary-dark)"><?= formatPrice($order['total_amount']) ?></span></p>
        <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
    </div>
    <div class="card" style="flex:1;padding:20px">
        <h3 class="mb-1">Khách hàng</h3>
        <p><strong>Tên:</strong> <?= sanitize($order['user_name']) ?></p>
        <p><strong>Email:</strong> <?= sanitize($order['user_email']) ?></p>
        <p><strong>SĐT:</strong> <?= sanitize($order['user_phone'] ?? 'N/A') ?></p>
        <p><strong>Địa chỉ:</strong> <?= sanitize($order['shipping_address']) ?></p>
    </div>
</div>
<div class="card"><div class="table-responsive"><table>
    <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th></tr></thead>
    <tbody><?php foreach($items as $i): ?>
        <tr><td class="d-flex gap-1 align-center"><img src="<?= BASE_URL ?>public/uploads/<?= $i['image'] ?>" style="width:40px;height:54px;object-fit:cover;border-radius:4px" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'"><strong><?= sanitize($i['title']) ?></strong></td>
        <td><?= formatPrice($i['price']) ?></td><td><?= $i['quantity'] ?></td><td><strong><?= formatPrice($i['price']*$i['quantity']) ?></strong></td></tr>
    <?php endforeach; ?></tbody>
</table></div></div>
