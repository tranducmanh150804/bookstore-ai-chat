<div class="admin-header"><h2><i class="fas fa-shopping-bag"></i> Quản lý đơn hàng</h2>
    <div class="d-flex gap-1">
        <a href="<?= url('order','adminOrders') ?>" class="btn btn-sm <?= !isset($_GET['status']) ? 'btn-primary' : 'btn-outline' ?>">Tất cả</a>
        <a href="<?= url('order','adminOrders',['status'=>0]) ?>" class="btn btn-sm <?= (isset($_GET['status'])&&$_GET['status']=='0') ? 'btn-primary' : 'btn-outline' ?>">Chờ duyệt</a>
        <a href="<?= url('order','adminOrders',['status'=>2]) ?>" class="btn btn-sm <?= (isset($_GET['status'])&&$_GET['status']=='2') ? 'btn-primary' : 'btn-outline' ?>">Đang giao</a>
        <a href="<?= url('order','adminOrders',['status'=>3]) ?>" class="btn btn-sm <?= (isset($_GET['status'])&&$_GET['status']=='3') ? 'btn-primary' : 'btn-outline' ?>">Đã giao</a>
    </div>
</div>
<div class="card"><div class="table-responsive"><table>
    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Phương thức</th><th>Trạng thái</th><th>Ngày đặt</th><th>Thao tác</th></tr></thead>
    <tbody>
    <?php foreach($orders as $o): $st = getOrderStatusLabel($o['order_status']); ?>
        <tr>
            <td><strong>#<?= $o['id'] ?></strong></td>
            <td><?= sanitize($o['user_name']) ?></td>
            <td><strong><?= formatPrice($o['total_amount']) ?></strong></td>
            <td><?= $o['payment_method'] ?></td>
            <td><span class="badge <?= $st['class'] ?>"><?= $st['text'] ?></span></td>
            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
            <td class="d-flex gap-1">
                <a href="<?= url('order','adminOrderDetail',['id'=>$o['id']]) ?>" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>
                <?php if($o['order_status'] == 0): ?>
                    <form method="POST" style="display:inline"><input type="hidden" name="order_id" value="<?= $o['id'] ?>"><input type="hidden" name="order_action" value="approve"><button class="btn btn-sm btn-success" title="Duyệt"><i class="fas fa-check"></i></button></form>
                    <form method="POST" style="display:inline"><input type="hidden" name="order_id" value="<?= $o['id'] ?>"><input type="hidden" name="order_action" value="cancel"><button class="btn btn-sm btn-danger" data-confirm="Hủy đơn này?" title="Hủy"><i class="fas fa-times"></i></button></form>
                <?php elseif($o['order_status'] == 2): ?>
                    <form method="POST" style="display:inline"><input type="hidden" name="order_id" value="<?= $o['id'] ?>"><input type="hidden" name="order_action" value="deliver"><button class="btn btn-sm btn-success" title="Đã giao"><i class="fas fa-truck"></i></button></form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>
