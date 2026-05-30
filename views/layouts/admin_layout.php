<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - Admin BookStore' : 'Admin BookStore' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php if (isset($useChart)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <a href="<?= url('book', 'home') ?>" class="logo">
                <i class="fas fa-book-open"></i> BookStore
            </a>
            <nav>
                <a href="<?= url('admin', 'dashboard') ?>" class="nav-item <?= ($action ?? '') == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?= url('book', 'adminManageBook') ?>" class="nav-item <?= ($controller ?? '') == 'book' && ($action ?? '') != 'home' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> Quản lý sách
                </a>
                <a href="<?= url('category', 'manage') ?>" class="nav-item <?= ($controller ?? '') == 'category' ? 'active' : '' ?>">
                    <i class="fas fa-folder"></i> Danh mục
                </a>
                <a href="<?= url('order', 'adminOrders') ?>" class="nav-item <?= ($controller ?? '') == 'order' && ($action ?? '') == 'adminOrders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-bag"></i> Đơn hàng
                </a>
                <a href="<?= url('user', 'manageUsers') ?>" class="nav-item <?= ($action ?? '') == 'manageUsers' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Người dùng
                </a>
                <a href="<?= url('promotion', 'manage') ?>" class="nav-item <?= ($controller ?? '') == 'promotion' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> Khuyến mãi
                </a>
                <a href="<?= url('chatbot', 'adminViewHistory') ?>" class="nav-item <?= ($controller ?? '') == 'chatbot' ? 'active' : '' ?>">
                    <i class="fas fa-robot"></i> Chatbot AI
                </a>
                <a href="<?= url('admin', 'reports') ?>" class="nav-item <?= ($action ?? '') == 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar"></i> Thống kê
                </a>
                <hr style="border-color:rgba(255,255,255,.1);margin:16px 20px;">
                <a href="<?= url('book', 'home') ?>" class="nav-item">
                    <i class="fas fa-globe"></i> Xem website
                </a>
                <a href="<?= url('user', 'logout') ?>" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </nav>
        </aside>

        <div class="admin-content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?>">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>
