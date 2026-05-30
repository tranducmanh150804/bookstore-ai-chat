<div class="admin-header"><h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2><span style="color:var(--text-secondary)">Xin chào, <?= currentUserName() ?>!</span></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-dollar-sign"></i></div><div><div class="stat-value"><?= formatPrice($totalRevenue) ?></div><div class="stat-label">Tổng doanh thu</div></div></div>
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">Đơn hoàn thành</div></div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-clock"></i></div><div><div class="stat-value"><?= $pendingOrders ?></div><div class="stat-label">Đơn chờ duyệt</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-book"></i></div><div><div class="stat-value"><?= $totalBooks ?></div><div class="stat-label">Sách đang bán</div></div></div>
</div>
<div class="d-flex gap-2 flex-wrap">
    <div class="card" style="flex:2;min-width:400px;padding:20px">
        <h3 class="mb-2">Doanh thu 6 tháng gần nhất</h3>
        <canvas id="revenueChart" height="200"></canvas>
    </div>
    <div class="card" style="flex:1;min-width:280px;padding:20px">
        <h3 class="mb-2">Top sách bán chạy</h3>
        <?php if(empty($topBooks)): ?><p style="color:var(--text-secondary)">Chưa có dữ liệu.</p>
        <?php else: foreach($topBooks as $tb): ?>
            <div class="d-flex justify-between align-center mb-1" style="font-size:.88rem;padding:6px 0;border-bottom:1px solid var(--border)">
                <span><?= truncateText(sanitize($tb['title']),25) ?></span><span class="badge badge-primary"><?= $tb['total_sold'] ?> cuốn</span>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>
<?php if(!empty($lowStock)): ?>
<div class="card mt-2" style="padding:20px">
    <h3 class="mb-2" style="color:var(--danger)"><i class="fas fa-exclamation-triangle"></i> Sách sắp hết hàng</h3>
    <div class="d-flex gap-1 flex-wrap">
        <?php foreach($lowStock as $ls): ?><span class="badge badge-danger"><?= sanitize($ls['title']) ?> (<?= $ls['stock'] ?> cuốn)</span><?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar', data: {
        labels: <?= json_encode(array_column($monthlyRevenue, 'month')) ?>,
        datasets: [{label:'Doanh thu (VNĐ)',data:<?= json_encode(array_column($monthlyRevenue, 'revenue')) ?>,backgroundColor:'rgba(193,127,89,0.6)',borderColor:'#C17F59',borderWidth:1,borderRadius:6}]
    }, options: { responsive:true, scales:{y:{beginAtZero:true,ticks:{callback:v=>new Intl.NumberFormat('vi-VN').format(v)+'đ'}}} }
});
</script>
