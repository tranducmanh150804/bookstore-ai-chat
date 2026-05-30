<?php
/**
 * BookStore - Helper Functions
 */

/** Sanitize input string */
function sanitize($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

/** Redirect to URL */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

/** Redirect with full URL */
function redirectFull($url) {
    header("Location: " . $url);
    exit;
}

/** Build URL */
function url($controller = '', $action = '', $params = []) {
    $url = BASE_URL . "index.php?controller={$controller}&action={$action}";
    foreach ($params as $key => $val) {
        $url .= "&{$key}={$val}";
    }
    return $url;
}

/** Format price VNĐ */
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

/** Flash message - set */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Flash message - get and clear */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Check if user is logged in */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/** Check if user is admin */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1;
}

/** Get current user ID */
function currentUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/** Get current user name */
function currentUserName() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Khách';
}

/** Require login - redirect if not */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('index.php?controller=user&action=login');
    }
}

/** Require admin - redirect if not */
function requireAdmin() {
    if (!isAdmin()) {
        setFlash('danger', 'Bạn không có quyền truy cập.');
        redirect('index.php?controller=book&action=home');
    }
}

/** Get cart count */
function getCartCount() {
    if (isset($_SESSION['cart'])) {
        return array_sum(array_column($_SESSION['cart'], 'quantity'));
    }
    return 0;
}

/** Get cart total */
function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    }
    return $total;
}

/** Upload image file */
function uploadImage($file, $dir = 'public/uploads/') {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('book_') . '.' . $ext;
    $uploadPath = BASE_PATH . $dir . $filename;

    if (!is_dir(BASE_PATH . $dir)) {
        mkdir(BASE_PATH . $dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    }
    return false;
}

/** Truncate text */
function truncateText($text, $length = 100) {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

/** Get order status label */
function getOrderStatusLabel($status) {
    $labels = [
        0 => ['text' => 'Chờ duyệt', 'class' => 'badge-warning'],
        1 => ['text' => 'Đã duyệt', 'class' => 'badge-info'],
        2 => ['text' => 'Đang giao', 'class' => 'badge-primary'],
        3 => ['text' => 'Đã giao', 'class' => 'badge-success'],
        4 => ['text' => 'Đã hủy', 'class' => 'badge-danger'],
    ];
    return isset($labels[$status]) ? $labels[$status] : ['text' => 'N/A', 'class' => 'badge-secondary'];
}

/** Get payment status label */
function getPaymentStatusLabel($status) {
    return $status == 1
        ? ['text' => 'Đã thanh toán', 'class' => 'badge-success']
        : ['text' => 'Chưa thanh toán', 'class' => 'badge-warning'];
}

/** Remove Vietnamese diacritics for search */
function removeAccents($str) {
    $search = ['à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
               'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
               'ì','í','ị','ỉ','ĩ',
               'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
               'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
               'ỳ','ý','ỵ','ỷ','ỹ','đ',
               'À','Á','Ạ','Ả','Ã','Â','Ầ','Ấ','Ậ','Ẩ','Ẫ','Ă','Ằ','Ắ','Ặ','Ẳ','Ẵ',
               'È','É','Ẹ','Ẻ','Ẽ','Ê','Ề','Ế','Ệ','Ể','Ễ',
               'Ì','Í','Ị','Ỉ','Ĩ',
               'Ò','Ó','Ọ','Ỏ','Õ','Ô','Ồ','Ố','Ộ','Ổ','Ỗ','Ơ','Ờ','Ớ','Ợ','Ở','Ỡ',
               'Ù','Ú','Ụ','Ủ','Ũ','Ư','Ừ','Ứ','Ự','Ử','Ữ',
               'Ỳ','Ý','Ỵ','Ỷ','Ỹ','Đ'];
    $replace = ['a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
                'e','e','e','e','e','e','e','e','e','e','e',
                'i','i','i','i','i',
                'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
                'u','u','u','u','u','u','u','u','u','u','u',
                'y','y','y','y','y','d',
                'A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A',
                'E','E','E','E','E','E','E','E','E','E','E',
                'I','I','I','I','I',
                'O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O',
                'U','U','U','U','U','U','U','U','U','U','U',
                'Y','Y','Y','Y','Y','D'];
    return str_replace($search, $replace, $str);
}
