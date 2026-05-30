<?php
require_once BASE_PATH . 'models/PromotionModel.php';

class PromotionController {
    private $model;
    public function __construct() { $this->model = new PromotionModel(); }

    public function manageAction() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'code' => strtoupper(sanitize($_POST['code'] ?? '')),
                'discount_value' => floatval($_POST['discount_value'] ?? 0),
                'quantity' => intval($_POST['quantity'] ?? 0),
                'start_date' => $_POST['start_date'] ?? '',
                'end_date' => $_POST['end_date'] ?? '',
                'status' => intval($_POST['status'] ?? 1)
            ];
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0) {
                $this->model->update($id, $data);
                setFlash('success', 'Cập nhật khuyến mãi thành công.');
            } else {
                $this->model->insert($data);
                setFlash('success', 'Thêm mã khuyến mãi thành công.');
            }
            redirect('index.php?controller=promotion&action=manage');
        }
        if (isset($_GET['delete'])) {
            $newStatus = $this->model->toggleStatus(intval($_GET['delete']));
            if ($newStatus) {
                setFlash('success', 'Đã kích hoạt lại mã khuyến mãi.');
            } else {
                setFlash('success', 'Đã vô hiệu hóa mã khuyến mãi.');
            }
            redirect('index.php?controller=promotion&action=manage');
        }
        if (isset($_GET['destroy'])) {
            $this->model->hardDelete(intval($_GET['destroy']));
            setFlash('success', 'Đã xóa vĩnh viễn mã khuyến mãi.');
            redirect('index.php?controller=promotion&action=manage');
        }
        $promotions = $this->model->getAll();
        $editPromo = isset($_GET['edit']) ? $this->model->getById(intval($_GET['edit'])) : null;
        $pageTitle = 'Quản lý khuyến mãi'; $controller = 'promotion'; $action = 'manage';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/promotions.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }
}
