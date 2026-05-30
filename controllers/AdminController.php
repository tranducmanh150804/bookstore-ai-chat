<?php
require_once BASE_PATH . 'models/OrderModel.php';
require_once BASE_PATH . 'models/BookModel.php';
require_once BASE_PATH . 'models/UserModel.php';

class AdminController {
    public function dashboardAction() {
        requireAdmin();
        $orderModel = new OrderModel();
        $bookModel = new BookModel();
        $userModel = new UserModel();

        $totalRevenue = $orderModel->getTotalRevenue();
        $totalOrders = $orderModel->countByStatus(3);
        $pendingOrders = $orderModel->countByStatus(0);
        $totalBooks = $bookModel->countAll();
        $totalUsers = $userModel->countAll();
        $monthlyRevenue = $orderModel->getMonthlyRevenue(6);
        $topBooks = $bookModel->getTopSelling(5);
        $lowStock = $bookModel->getLowStock(10);

        $pageTitle = 'Dashboard'; $controller = 'admin'; $action = 'dashboard';
        $useChart = true;
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/dashboard.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }

    public function reportsAction() {
        requireAdmin();
        $orderModel = new OrderModel();
        $bookModel = new BookModel();

        // Mặc định: 30 ngày gần nhất
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        // Dữ liệu tổng quan
        $summary = $orderModel->getRevenueByRange($dateFrom, $dateTo);
        $completedOrders = $orderModel->countByStatusAndRange(3, $dateFrom, $dateTo);
        $pendingOrders = $orderModel->countByStatusAndRange(0, $dateFrom, $dateTo);
        $cancelledOrders = $orderModel->countByStatusAndRange(4, $dateFrom, $dateTo);

        // Doanh thu theo ngày
        $dailyRevenue = $orderModel->getDailyRevenue($dateFrom, $dateTo);
        
        // Doanh thu theo tháng
        $monthlyRevenue = $orderModel->getMonthlyRevenueByRange($dateFrom, $dateTo);
        
        // Top sách bán chạy
        $topBooks = $orderModel->getTopSellingByRange($dateFrom, $dateTo, 10);
        
        // Doanh thu theo danh mục
        $categoryRevenue = $orderModel->getRevenueByCategoryRange($dateFrom, $dateTo);

        // Doanh thu 12 tháng gần nhất (cho tổng quan)
        $yearlyRevenue = $orderModel->getMonthlyRevenue(12);

        $pageTitle = 'Thống kê & Báo cáo'; $controller = 'admin'; $action = 'reports';
        $useChart = true;
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/reports.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }

    /** AJAX endpoint for reports data */
    public function reportsDataAction() {
        requireAdmin();
        header('Content-Type: application/json');
        
        $orderModel = new OrderModel();
        
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');
        
        $summary = $orderModel->getRevenueByRange($dateFrom, $dateTo);
        $completedOrders = $orderModel->countByStatusAndRange(3, $dateFrom, $dateTo);
        $pendingOrders = $orderModel->countByStatusAndRange(0, $dateFrom, $dateTo);
        $cancelledOrders = $orderModel->countByStatusAndRange(4, $dateFrom, $dateTo);
        $dailyRevenue = $orderModel->getDailyRevenue($dateFrom, $dateTo);
        $monthlyRevenue = $orderModel->getMonthlyRevenueByRange($dateFrom, $dateTo);
        $topBooks = $orderModel->getTopSellingByRange($dateFrom, $dateTo, 10);
        $categoryRevenue = $orderModel->getRevenueByCategoryRange($dateFrom, $dateTo);
        
        echo json_encode([
            'success' => true,
            'summary' => $summary,
            'completedOrders' => $completedOrders,
            'pendingOrders' => $pendingOrders,
            'cancelledOrders' => $cancelledOrders,
            'dailyRevenue' => $dailyRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'topBooks' => $topBooks,
            'categoryRevenue' => $categoryRevenue
        ]);
        exit;
    }
}
