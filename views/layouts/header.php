<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BookStore - Hệ thống bán sách online với Chatbot AI gợi ý sách thông minh">
    <title><?= isset($pageTitle) ? $pageTitle . ' - BookStore' : 'BookStore - Nhà sách trực tuyến' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-inner container">
            <a href="<?= url('book', 'home') ?>" class="logo">
                <i class="fas fa-book-open"></i> BookStore
            </a>

            <form class="search-bar" action="<?= url('book', 'search') ?>" method="GET">
                <input type="hidden" name="controller" value="book">
                <input type="hidden" name="action" value="search">
                <input type="text" name="keyword" placeholder="Tìm kiếm sách, tác giả..." value="<?= isset($_GET['keyword']) ? sanitize($_GET['keyword']) : '' ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>

            <nav class="nav-links">
                <a href="<?= url('book', 'home') ?>" class="nav-link" title="Trang chủ"><i class="fas fa-home"></i> <span>Trang chủ</span></a>
                <a href="<?= url('book', 'search') ?>" class="nav-link" title="Tất cả sách"><i class="fas fa-book"></i> <span>Tất cả sách</span></a>
                <a href="<?= url('order', 'cart') ?>" class="cart-icon" title="Giỏ hàng">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if (getCartCount() > 0): ?>
                        <span class="cart-count"><?= getCartCount() ?></span>
                    <?php endif; ?>
                </a>

                <?php if (isLoggedIn()): ?>
                    <!-- Notification Bell -->
                    <div class="notification-bell" id="notif-bell">
                        <button onclick="toggleNotifications(event)" title="Thông báo">
                            <i class="fas fa-bell"></i>
                            <span class="notif-badge" id="notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="notif-dropdown" id="notif-dropdown">
                            <div class="notif-header">
                                <strong><i class="fas fa-bell"></i> Thông báo</strong>
                                <button onclick="markAllRead()" class="notif-readall">Đọc tất cả</button>
                            </div>
                            <div class="notif-list" id="notif-list">
                                <div class="notif-empty">Đang tải...</div>
                            </div>
                        </div>
                    </div>

                    <div class="user-menu" id="user-menu">
                        <button onclick="document.getElementById('user-dropdown').classList.toggle('open'); event.stopPropagation();"><i class="fas fa-user-circle"></i> <?= sanitize(currentUserName()) ?></button>
                        <div class="user-dropdown" id="user-dropdown">
                            <?php if (isAdmin()): ?>
                                <a href="<?= url('admin', 'dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Admin BookStore</a>
                                <hr>
                            <?php endif; ?>
                            <a href="<?= url('user', 'profile') ?>"><i class="fas fa-user-edit"></i> Tài khoản</a>
                            <a href="<?= url('order', 'myOrders') ?>"><i class="fas fa-box"></i> Đơn hàng</a>
                            <a href="<?= url('order', 'history') ?>"><i class="fas fa-history"></i> Lịch sử mua</a>
                            <hr>
                            <a href="<?= url('user', 'logout') ?>"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                        </div>
                    </div>
                    <script>
                    document.addEventListener('click', function(e) {
                        var dd = document.getElementById('user-dropdown');
                        if (dd && !document.getElementById('user-menu').contains(e.target)) dd.classList.remove('open');
                        var nd = document.getElementById('notif-dropdown');
                        if (nd && !document.getElementById('notif-bell').contains(e.target)) nd.classList.remove('open');
                    });
                    function toggleNotifications(e) {
                        e.stopPropagation();
                        var dd = document.getElementById('notif-dropdown');
                        dd.classList.toggle('open');
                        if (dd.classList.contains('open')) loadNotifications();
                    }
                    function loadNotifications() {
                        fetch('<?= BASE_URL ?>api/notifications.php?action=list')
                        .then(r => r.json()).then(data => {
                            if (!data.success) return;
                            updateBadge(data.unread);
                            var list = document.getElementById('notif-list');
                            if (data.notifications.length === 0) {
                                list.innerHTML = '<div class="notif-empty"><i class="fas fa-bell-slash"></i> Chưa có thông báo</div>';
                                return;
                            }
                            list.innerHTML = data.notifications.map(n => `
                                <a href="${n.link ? '<?= BASE_URL ?>' + n.link : '#'}" class="notif-item ${n.is_read == 0 ? 'unread' : ''}" onclick="markRead(${n.id})">
                                    <div class="notif-icon notif-${n.type}"><i class="fas ${n.icon}"></i></div>
                                    <div class="notif-content">
                                        <div class="notif-title">${n.title}</div>
                                        <div class="notif-msg">${n.message}</div>
                                        <div class="notif-time">${timeAgo(n.created_at)}</div>
                                    </div>
                                </a>
                            `).join('');
                        });
                    }
                    function updateBadge(count) {
                        var b = document.getElementById('notif-badge');
                        if (count > 0) { b.textContent = count > 9 ? '9+' : count; b.style.display = 'flex'; }
                        else { b.style.display = 'none'; }
                    }
                    function markRead(id) {
                        fetch('<?= BASE_URL ?>api/notifications.php', {
                            method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'},
                            body: 'action=read&id=' + id
                        });
                    }
                    function markAllRead() {
                        fetch('<?= BASE_URL ?>api/notifications.php', {
                            method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'},
                            body: 'action=readAll'
                        }).then(() => { loadNotifications(); });
                    }
                    function timeAgo(dateStr) {
                        var d = new Date(dateStr), now = new Date(), diff = Math.floor((now - d) / 1000);
                        if (diff < 60) return 'Vừa xong';
                        if (diff < 3600) return Math.floor(diff/60) + ' phút trước';
                        if (diff < 86400) return Math.floor(diff/3600) + ' giờ trước';
                        return Math.floor(diff/86400) + ' ngày trước';
                    }
                    // Auto check mỗi 30s
                    setInterval(function() {
                        fetch('<?= BASE_URL ?>api/notifications.php?action=count')
                        .then(r => r.json()).then(data => { if (data.success) updateBadge(data.unread); });
                    }, 30000);
                    // Load ban đầu
                    fetch('<?= BASE_URL ?>api/notifications.php?action=count')
                    .then(r => r.json()).then(data => { if (data.success) updateBadge(data.unread); });
                    </script>
                <?php else: ?>
                    <a href="<?= url('user', 'login') ?>"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                    <a href="<?= url('user', 'register') ?>" class="btn btn-primary btn-sm">Đăng ký</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <?php $flash = getFlash(); if ($flash): ?>
            <div class="container mt-2">
                <div class="alert alert-<?= $flash['type'] ?>">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?>"></i>
                    <?= $flash['message'] ?>
                </div>
            </div>
        <?php endif; ?>
