<?php
require_once BASE_PATH . 'models/UserModel.php';
require_once BASE_PATH . 'models/CartModel.php';
require_once BASE_PATH . 'models/NotificationModel.php';

class UserController {
    private $model;
    public function __construct() { $this->model = new UserModel(); }

    public function loginAction() {
        if (isLoggedIn()) redirect('index.php?controller=book&action=home');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if (empty($email) || empty($password)) {
                setFlash('danger', 'Vui lòng nhập đầy đủ thông tin.');
            } else {
                $result = $this->model->checkLogin($email, $password);
                if (is_array($result) && isset($result['error'])) {
                    setFlash('danger', $result['error']);
                } elseif ($result) {
                    $_SESSION['user_id'] = $result['id'];
                    $_SESSION['user_name'] = $result['name'];
                    $_SESSION['user_email'] = $result['email'];
                    $_SESSION['user_role'] = $result['role'];
                    // Load giỏ hàng từ DB vào session
                    $cartModel = new CartModel();
                    $cartModel->loadToSession($result['id']);
                    setFlash('success', 'Đăng nhập thành công!');
                    redirect($result['role'] == 1 ? 'index.php?controller=admin&action=dashboard' : 'index.php?controller=book&action=home');
                } else {
                    setFlash('danger', 'Email hoặc mật khẩu không đúng.');
                }
            }
        }
        $pageTitle = 'Đăng nhập';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/auth/login.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function registerAction() {
        if (isLoggedIn()) redirect('index.php?controller=book&action=home');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (empty($name) || empty($email) || empty($password)) {
                setFlash('danger', 'Vui lòng nhập đầy đủ thông tin bắt buộc.');
            } elseif ($password !== $confirm) {
                setFlash('danger', 'Mật khẩu xác nhận không khớp.');
            } elseif (strlen($password) < 6) {
                setFlash('danger', 'Mật khẩu phải có ít nhất 6 ký tự.');
            } elseif ($this->model->getByEmail($email)) {
                setFlash('danger', 'Email đã được sử dụng.');
            } else {
                $this->model->insert(['name' => $name, 'email' => $email, 'phone' => $phone, 'password' => $password]);
                // Lấy ID user vừa tạo để gửi thông báo chào mừng
                $newUser = $this->model->getByEmail($email);
                if ($newUser) NotificationModel::notifyWelcome($newUser['id']);
                setFlash('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
                redirect('index.php?controller=user&action=login');
            }
        }
        $pageTitle = 'Đăng ký';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/auth/register.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function logoutAction() {
        // Lưu giỏ hàng vào DB trước khi đăng xuất
        if (isLoggedIn()) {
            $cartModel = new CartModel();
            $cartModel->saveFromSession(currentUserId());
        }
        session_destroy();
        header("Location: " . BASE_URL . "index.php?controller=user&action=login");
        exit;
    }

    public function profileAction() {
        requireLogin();
        $user = $this->model->getById(currentUserId());
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update(currentUserId(), [
                'name' => sanitize($_POST['name'] ?? ''),
                'phone' => sanitize($_POST['phone'] ?? ''),
                'address' => sanitize($_POST['address'] ?? '')
            ]);
            $_SESSION['user_name'] = sanitize($_POST['name'] ?? $user['name']);
            setFlash('success', 'Cập nhật thông tin thành công!');
            redirect('index.php?controller=user&action=profile');
        }
        $pageTitle = 'Quản lý tài khoản';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/account/profile.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function changePasswordAction() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->model->getById(currentUserId());
            $old = $_POST['old_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (!password_verify($old, $user['password'])) {
                setFlash('danger', 'Mật khẩu cũ không đúng.');
            } elseif (strlen($new) < 6) {
                setFlash('danger', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
            } elseif ($new !== $confirm) {
                setFlash('danger', 'Mật khẩu xác nhận không khớp.');
            } else {
                $this->model->updatePassword(currentUserId(), $new);
                setFlash('success', 'Đổi mật khẩu thành công!');
            }
            redirect('index.php?controller=user&action=changePassword');
        }
        $pageTitle = 'Đổi mật khẩu';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/account/change_password.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function manageUsersAction() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_user_id'])) {
                // Xóa tài khoản
                $result = $this->model->deleteUser(intval($_POST['delete_user_id']));
                setFlash($result ? 'success' : 'danger', $result ? 'Đã xóa tài khoản thành công.' : 'Không thể xóa tài khoản này.');
            } elseif (isset($_POST['user_id'])) {
                // Khóa/mở khóa
                $this->model->banUser($_POST['user_id']);
                setFlash('success', 'Cập nhật trạng thái tài khoản thành công.');
            }
            redirect('index.php?controller=user&action=manageUsers');
        }
        $users = $this->model->getAllCustomers();
        $pageTitle = 'Quản lý người dùng';
        $controller = 'user'; $action = 'manageUsers';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/users.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }
}
