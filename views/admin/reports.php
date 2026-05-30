<div class="admin-header">
    <h2><i class="fas fa-chart-bar"></i> Thống kê & Báo cáo</h2>
</div>

<!-- Date Filter -->
<div class="report-filter card" style="padding:20px;margin-bottom:24px">
    <div class="filter-row">
        <div class="filter-group">
            <label><i class="fas fa-calendar-alt"></i> Từ ngày</label>
            <input type="date" id="dateFrom" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="filter-group">
            <label><i class="fas fa-calendar-alt"></i> Đến ngày</label>
            <input type="date" id="dateTo" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <div class="filter-group filter-actions">
            <button class="btn btn-primary" onclick="applyFilter()"><i class="fas fa-search"></i> Xem báo cáo</button>
        </div>
    </div>
    <div class="filter-presets-row">
        <span style="font-size:.82rem;color:var(--text-secondary);font-weight:500">Xem nhanh:</span>
        <button class="btn btn-secondary btn-sm" onclick="setPreset('today')">Hôm nay</button>
        <button class="btn btn-secondary btn-sm" onclick="setPreset('week')">7 ngày</button>
        <button class="btn btn-secondary btn-sm" onclick="setPreset('month')">Tháng này</button>
        <button class="btn btn-secondary btn-sm" onclick="setPreset('quarter')">Quý này</button>
        <button class="btn btn-secondary btn-sm" onclick="setPreset('year')">Năm nay</button>
    </div>
</div>

<!-- Summary Stats -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card report-stat">
        <div class="stat-icon green"><i class="fas fa-dollar-sign"></i></div>
        <div><div class="stat-value" id="statRevenue"><?= formatPrice($summary['total_revenue'] ?? 0) ?></div><div class="stat-label">Doanh thu</div></div>
    </div>
    <div class="stat-card report-stat">
        <div class="stat-icon blue"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value" id="statCompleted"><?= $completedOrders ?></div><div class="stat-label">Đơn hoàn thành</div></div>
    </div>
    <div class="stat-card report-stat">
        <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
        <div><div class="stat-value" id="statPending"><?= $pendingOrders ?></div><div class="stat-label">Đơn chờ duyệt</div></div>
    </div>
    <div class="stat-card report-stat">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div><div class="stat-value" id="statCancelled"><?= $cancelledOrders ?></div><div class="stat-label">Đơn đã hủy</div></div>
    </div>
</div>

<!-- Charts Row 1: Daily + Monthly -->
<div class="report-charts-row">
    <div class="card report-chart-card" style="flex:3">
        <div class="chart-header"><h3><i class="fas fa-chart-area"></i> Doanh thu theo ngày</h3></div>
        <div class="chart-body"><canvas id="dailyChart"></canvas></div>
    </div>
    <div class="card report-chart-card" style="flex:2">
        <div class="chart-header"><h3><i class="fas fa-chart-bar"></i> Doanh thu theo tháng</h3></div>
        <div class="chart-body"><canvas id="monthlyChart"></canvas></div>
    </div>
</div>

<!-- Charts Row 2: Category Pie + Yearly Overview -->
<div class="report-charts-row" style="margin-top:20px">
    <div class="card report-chart-card" style="flex:2">
        <div class="chart-header"><h3><i class="fas fa-chart-pie"></i> Doanh thu theo danh mục</h3></div>
        <div class="chart-body chart-body-pie"><canvas id="categoryChart"></canvas></div>
    </div>
    <div class="card report-chart-card" style="flex:3">
        <div class="chart-header"><h3><i class="fas fa-chart-line"></i> Tổng quan 12 tháng gần nhất</h3></div>
        <div class="chart-body"><canvas id="yearlyChart"></canvas></div>
    </div>
</div>

<!-- Top Books Table -->
<div class="card" style="padding:20px;margin-top:20px">
    <h3 style="margin-bottom:16px;display:flex;align-items:center;gap:8px">
        <i class="fas fa-trophy" style="color:var(--warning)"></i> Top 10 sách bán chạy nhất
        <span style="font-size:.8rem;color:var(--text-secondary);font-weight:400">(trong khoảng thời gian đã chọn)</span>
    </h3>
    <?php if(empty($topBooks)): ?>
        <div style="text-align:center;padding:40px;color:var(--text-secondary)">
            <i class="fas fa-inbox" style="font-size:2.5rem;opacity:.4;display:block;margin-bottom:12px"></i>
            Chưa có dữ liệu trong khoảng thời gian này.
        </div>
    <?php else: ?>
    <div class="table-responsive" id="topBooksTable">
        <table>
            <thead><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th>Đã bán</th><th>Doanh thu</th></tr></thead>
            <tbody>
            <?php foreach($topBooks as $i => $tb): ?>
                <tr>
                    <td><span class="rank-badge rank-<?= $i < 3 ? $i+1 : 'default' ?>"><?= $i+1 ?></span></td>
                    <td><strong><?= sanitize($tb['title']) ?></strong></td>
                    <td><?= sanitize($tb['author']) ?></td>
                    <td><span class="badge badge-primary"><?= $tb['total_sold'] ?> cuốn</span></td>
                    <td style="font-weight:600;color:var(--primary-dark)"><?= formatPrice($tb['total_revenue']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<style>
.report-filter .filter-row { display:flex; align-items:flex-end; gap:12px; flex-wrap:wrap; }
.report-filter .filter-group { display:flex; flex-direction:column; gap:6px; }
.report-filter .filter-group label { font-size:.82rem; font-weight:600; color:var(--text-secondary); display:flex; align-items:center; gap:4px; white-space:nowrap; }
.report-filter .filter-group input { min-width:160px; }
.filter-actions { justify-content:flex-end; }
.filter-presets-row { display:flex; gap:8px; align-items:center; margin-top:14px; padding-top:14px; border-top:1px solid var(--border); flex-wrap:wrap; }
.report-charts-row { display:flex; gap:20px; }
.report-chart-card { padding:0; overflow:hidden; }
.report-chart-card:hover { transform:none; }
.chart-header { padding:16px 20px 0; }
.chart-header h3 { font-size:1rem; display:flex; align-items:center; gap:8px; color:var(--text); }
.chart-body { padding:12px 16px 16px; }
.chart-body-pie { max-width:320px; margin:0 auto; }
.report-stat { transition:var(--transition); position:relative; overflow:hidden; }
.report-stat::after { content:''; position:absolute; top:0; right:0; width:80px; height:100%; background:linear-gradient(90deg,transparent,rgba(193,127,89,.04)); pointer-events:none; }
.rank-badge { display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:50%; font-size:.78rem; font-weight:700; }
.rank-1 { background:linear-gradient(135deg,#FFD700,#FFA500); color:#fff; box-shadow:0 2px 8px rgba(255,215,0,.4); }
.rank-2 { background:linear-gradient(135deg,#C0C0C0,#A0A0A0); color:#fff; }
.rank-3 { background:linear-gradient(135deg,#CD7F32,#A0522D); color:#fff; }
.rank-default { background:var(--primary-light); color:var(--primary-dark); }
@media(max-width:900px) { .report-charts-row { flex-direction:column; } .stats-grid { grid-template-columns:repeat(2,1fr) !important; } .report-filter .filter-row { flex-direction:column; align-items:stretch; } }
</style>

<script>
// ============ CHART DATA FROM PHP ============
const initDaily = <?= json_encode($dailyRevenue) ?>;
const initMonthly = <?= json_encode($monthlyRevenue) ?>;
const initCategory = <?= json_encode($categoryRevenue) ?>;
const initYearly = <?= json_encode($yearlyRevenue) ?>;

const COLORS = ['#C17F59','#5B8CA5','#5B8C5A','#D4A03C','#C75050','#8B6F4E','#7B68EE','#E8855E','#48BFA5','#D4A574'];
const fmt = v => new Intl.NumberFormat('vi-VN').format(v) + 'đ';

// ============ DAILY CHART ============
const dailyCtx = document.getElementById('dailyChart').getContext('2d');
let dailyChart = new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: initDaily.map(r => { const d = new Date(r.date); return d.getDate()+'/'+(d.getMonth()+1); }),
        datasets: [{
            label: 'Doanh thu', data: initDaily.map(r => r.revenue),
            borderColor: '#C17F59', backgroundColor: 'rgba(193,127,89,0.12)',
            fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#C17F59', pointHoverRadius: 6, borderWidth: 2.5
        },{
            label: 'Số đơn', data: initDaily.map(r => r.orders),
            borderColor: '#5B8CA5', backgroundColor: 'rgba(91,140,165,0.08)',
            fill: false, tension: .4, pointRadius: 2, borderWidth: 2, yAxisID: 'y1', borderDash: [5,5]
        }]
    },
    options: {
        responsive: true, interaction: { intersect: false, mode: 'index' },
        plugins: { tooltip: { callbacks: { label: ctx => ctx.dataset.label === 'Doanh thu' ? 'Doanh thu: '+fmt(ctx.raw) : 'Số đơn: '+ctx.raw } } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => fmt(v) }, grid: { color: 'rgba(0,0,0,.05)' } },
            y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});

// ============ MONTHLY CHART ============
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
let monthlyChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: initMonthly.map(r => r.month),
        datasets: [{ label: 'Doanh thu', data: initMonthly.map(r => r.revenue), backgroundColor: COLORS.slice(0, initMonthly.length).map(c => c + '99'), borderColor: COLORS.slice(0, initMonthly.length), borderWidth: 1, borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => fmt(v) }, grid: { color:'rgba(0,0,0,.05)' } }, x: { grid: { display: false } } } }
});

// ============ CATEGORY PIE ============
const catCtx = document.getElementById('categoryChart').getContext('2d');
let categoryChart = new Chart(catCtx, {
    type: 'doughnut',
    data: {
        labels: initCategory.map(r => r.category_name || 'Chưa phân loại'),
        datasets: [{ data: initCategory.map(r => r.revenue), backgroundColor: COLORS, borderWidth: 2, borderColor: '#fff', hoverOffset: 8 }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } }, tooltip: { callbacks: { label: ctx => ctx.label + ': ' + fmt(ctx.raw) } } } }
});

// ============ YEARLY OVERVIEW ============
const yearCtx = document.getElementById('yearlyChart').getContext('2d');
new Chart(yearCtx, {
    type: 'line',
    data: {
        labels: initYearly.map(r => r.month),
        datasets: [{
            label: 'Doanh thu 12 tháng', data: initYearly.map(r => r.revenue),
            borderColor: '#5B8C5A', backgroundColor: 'rgba(91,140,90,0.1)',
            fill: true, tension: .3, pointRadius: 4, pointBackgroundColor: '#5B8C5A', borderWidth: 2.5
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { callback: v => fmt(v) }, grid: { color:'rgba(0,0,0,.05)' } }, x: { grid: { display: false } } } }
});

// ============ PRESETS & FILTER ============
function setPreset(type) {
    const today = new Date();
    let from = new Date();
    switch(type) {
        case 'today': from = new Date(); break;
        case 'week': from.setDate(today.getDate() - 6); break;
        case 'month': from = new Date(today.getFullYear(), today.getMonth(), 1); break;
        case 'quarter': from = new Date(today.getFullYear(), Math.floor(today.getMonth()/3)*3, 1); break;
        case 'year': from = new Date(today.getFullYear(), 0, 1); break;
    }
    document.getElementById('dateFrom').value = from.toISOString().split('T')[0];
    document.getElementById('dateTo').value = today.toISOString().split('T')[0];
    applyFilter();
}

function applyFilter() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    if (!dateFrom || !dateTo) return alert('Vui lòng chọn đầy đủ ngày!');
    if (dateFrom > dateTo) return alert('Ngày bắt đầu phải nhỏ hơn ngày kết thúc!');

    // Show loading
    document.querySelectorAll('.report-stat .stat-value').forEach(el => el.style.opacity = '.4');

    fetch(`<?= url('admin','reportsData') ?>&date_from=${dateFrom}&date_to=${dateTo}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            // Update stats
            document.getElementById('statRevenue').textContent = fmt(data.summary.total_revenue);
            document.getElementById('statCompleted').textContent = data.completedOrders;
            document.getElementById('statPending').textContent = data.pendingOrders;
            document.getElementById('statCancelled').textContent = data.cancelledOrders;
            document.querySelectorAll('.report-stat .stat-value').forEach(el => el.style.opacity = '1');

            // Update daily chart
            dailyChart.data.labels = data.dailyRevenue.map(r => { const d = new Date(r.date); return d.getDate()+'/'+(d.getMonth()+1); });
            dailyChart.data.datasets[0].data = data.dailyRevenue.map(r => r.revenue);
            dailyChart.data.datasets[1].data = data.dailyRevenue.map(r => r.orders);
            dailyChart.update();

            // Update monthly chart
            monthlyChart.data.labels = data.monthlyRevenue.map(r => r.month);
            monthlyChart.data.datasets[0].data = data.monthlyRevenue.map(r => r.revenue);
            monthlyChart.data.datasets[0].backgroundColor = COLORS.slice(0, data.monthlyRevenue.length).map(c => c+'99');
            monthlyChart.data.datasets[0].borderColor = COLORS.slice(0, data.monthlyRevenue.length);
            monthlyChart.update();

            // Update category chart
            categoryChart.data.labels = data.categoryRevenue.map(r => r.category_name || 'Chưa phân loại');
            categoryChart.data.datasets[0].data = data.categoryRevenue.map(r => r.revenue);
            categoryChart.update();

            // Update top books table
            updateTopBooks(data.topBooks);
        })
        .catch(err => console.error('Error:', err));
}

function updateTopBooks(books) {
    const container = document.getElementById('topBooksTable');
    if (!container) return;
    if (!books.length) {
        container.innerHTML = '<div style="text-align:center;padding:40px;color:var(--text-secondary)"><i class="fas fa-inbox" style="font-size:2.5rem;opacity:.4;display:block;margin-bottom:12px"></i>Chưa có dữ liệu trong khoảng thời gian này.</div>';
        return;
    }
    let html = '<table><thead><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th>Đã bán</th><th>Doanh thu</th></tr></thead><tbody>';
    books.forEach((b, i) => {
        const rankClass = i < 3 ? 'rank-'+(i+1) : 'rank-default';
        html += `<tr><td><span class="rank-badge ${rankClass}">${i+1}</span></td><td><strong>${b.title}</strong></td><td>${b.author}</td><td><span class="badge badge-primary">${b.total_sold} cuốn</span></td><td style="font-weight:600;color:var(--primary-dark)">${fmt(b.total_revenue)}</td></tr>`;
    });
    html += '</tbody></table>';
    container.innerHTML = html;
}
</script>
