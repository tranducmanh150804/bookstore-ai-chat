<?php
require_once BASE_PATH . 'models/CategoryModel.php';

class CategoryController {
    private $model;
    public function __construct() { $this->model = new CategoryModel(); }

    public function manageAction() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $desc = sanitize($_POST['description'] ?? '');
            $id = intval($_POST['id'] ?? 0);
            if (empty($name)) { setFlash('danger', 'Tên danh mục không được trống.'); }
            elseif ($id > 0) {
                $this->model->update($id, ['name' => $name, 'description' => $desc]);
                setFlash('success', 'Cập nhật danh mục thành công.');
            } else {
                $this->model->insert(['name' => $name, 'description' => $desc]);
                setFlash('success', 'Thêm danh mục thành công.');
            }
            redirect('index.php?controller=category&action=manage');
        }
        if (isset($_GET['delete'])) {
            if ($this->model->delete(intval($_GET['delete']))) {
                setFlash('success', 'Xóa danh mục thành công.');
            } else {
                setFlash('danger', 'Không thể xóa danh mục đang chứa sách.');
            }
            redirect('index.php?controller=category&action=manage');
        }
        $categories = $this->model->getAllCategories();
        $editCat = isset($_GET['edit']) ? $this->model->getById(intval($_GET['edit'])) : null;
        $pageTitle = 'Quản lý danh mục'; $controller = 'category'; $action = 'manage';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/categories.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }
}
