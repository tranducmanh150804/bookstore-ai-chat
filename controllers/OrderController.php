<?php
require_once BASE_PATH . 'models/OrderModel.php';
require_once BASE_PATH . 'models/OrderDetailModel.php';
require_once BASE_PATH . 'models/BookModel.php';
require_once BASE_PATH . 'models/PromotionModel.php';
require_once BASE_PATH . 'models/CartModel.php';
require_once BASE_PATH . 'models/NotificationModel.php';
require_once BASE_PATH . 'services/VNPayService.php';

class OrderController {
    private $orderModel, $detailModel, $bookModel, $promoModel;

    public function __construct() {
        $this->orderModel = new OrderModel();
        $this->detailModel = new OrderDetailModel();
        $this->bookModel = new BookModel();
        $this->promoModel = new PromotionModel();
    }

    // === CART ===
    public function cartAction() {
        $cart = $_SESSION['cart'] ?? [];
        $pageTitle = 'Giỏ hàng';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/cart/index.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function addToCartAction() {
        $bookId = intval($_POST['book_id'] ?? 0);
        $qty = intval($_POST['quantity'] ?? 1);
        $book = $this->bookModel->getBookById($bookId);
        if (!$book) { setFlash('danger', 'Sách không tồn tại.'); redirect('index.php?controller=book&action=home'); }
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$bookId])) {
            $newQty = $_SESSION['cart'][$bookId]['quantity'] + $qty;
            if ($newQty > $book['stock']) $newQty = $book['stock'];
            $_SESSION['cart'][$bookId]['quantity'] = $newQty;
        } else {
            $_SESSION['cart'][$bookId] = [
                'book_id' => $bookId, 'title' => $book['title'], 'author' => $book['author'],
                'price' => $book['price'], 'image' => $book['image'], 'quantity' => min($qty, $book['stock'])
            ];
        }
        setFlash('success', 'Đã thêm "' . $book['title'] . '" vào giỏ hàng!');
        // Đồng bộ vào DB nếu đã đăng nhập
        if (isLoggedIn()) {
            $cartModel = new CartModel();
            $cartModel->addItem(currentUserId(), $bookId, $qty);
        }
        // Quay lại trang chi tiết sách thay vì chuyển đến giỏ hàng
        redirect('index.php?controller=book&action=detail&id=' . $bookId);
    }

    public function buyNowAction() {
        $bookId = intval($_POST['book_id'] ?? 0);
        $qty = intval($_POST['quantity'] ?? 1);
        $book = $this->bookModel->getBookById($bookId);
        if (!$book) { setFlash('danger', 'Sách không tồn tại.'); redirect('index.php?controller=book&action=home'); }
        // Clear cart and add only this book
        $_SESSION['cart'] = [];
        $_SESSION['cart'][$bookId] = [
            'book_id' => $bookId, 'title' => $book['title'], 'author' => $book['author'],
            'price' => $book['price'], 'image' => $book['image'], 'quantity' => min($qty, $book['stock'])
        ];
        redirect('index.php?controller=order&action=checkout');
    }

    public function updateCartAction() {
        header('Content-Type: application/json');
        $bookId = intval($_POST['book_id'] ?? 0);
        $newQty = intval($_POST['quantity'] ?? 1);
        $book = $this->bookModel->getBookById($bookId);
        if (!$book || !isset($_SESSION['cart'][$bookId])) {
            echo json_encode(['status' => 'error', 'message' => 'Sách không tồn tại.']);
            return;
        }
        if ($newQty > $book['stock']) {
            echo json_encode(['status' => 'error', 'stock' => $book['stock'], 'message' => "Rất tiếc, shop chỉ còn {$book['stock']} cuốn."]);
            return;
        }
        if ($newQty <= 0) {
            unset($_SESSION['cart'][$bookId]);
        } else {
            $_SESSION['cart'][$bookId]['quantity'] = $newQty;
        }
        echo json_encode(['status' => 'success', 'newTotal' => getCartTotal(), 'cartCount' => getCartCount()]);
    }

    public function removeCartAction() {
        $bookId = intval($_GET['book_id'] ?? 0);
        if (isset($_SESSION['cart'][$bookId])) unset($_SESSION['cart'][$bookId]);
        setFlash('success', 'Đã xóa sách khỏi giỏ hàng.');
        redirect('index.php?controller=order&action=cart');
    }

    public function applyPromoAction() {
        header('Content-Type: application/json');
        $code = strtoupper(trim($_POST['code'] ?? ''));
        if (empty($code)) { echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập mã.']); return; }
        $promo = $this->promoModel->validateCode($code);
        if (!$promo) {
            echo json_encode(['status' => 'error', 'message' => 'Mã khuyến mãi không hợp lệ hoặc đã hết hạn!']);
            return;
        }
        $_SESSION['promo_id'] = $promo['id'];
        $_SESSION['promo_code'] = $promo['code'];
        $_SESSION['promo_discount'] = $promo['discount_value'];
        echo json_encode(['status' => 'success', 'discount' => $promo['discount_value'], 'message' => 'Áp dụng mã thành công!']);
    }

    // === PREPARE CHECKOUT (chỉ lấy sản phẩm đã chọn) ===
    public function prepareCheckoutAction() {
        requireLogin();
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) { setFlash('warning', 'Giỏ hàng trống.'); redirect('index.php?controller=order&action=cart'); }

        // Lấy danh sách sản phẩm đã tick
        $selectedItems = json_decode($_POST['selected_items'] ?? '[]', true);
        if (empty($selectedItems)) {
            setFlash('warning', 'Vui lòng chọn ít nhất 1 sản phẩm để thanh toán!');
            redirect('index.php?controller=order&action=cart');
        }

        // Lọc cart chỉ giữ sản phẩm đã chọn
        $checkoutCart = [];
        foreach ($cart as $bookId => $item) {
            if (in_array((string)$bookId, $selectedItems)) {
                $checkoutCart[$bookId] = $item;
            }
        }

        if (empty($checkoutCart)) {
            setFlash('warning', 'Không tìm thấy sản phẩm đã chọn.');
            redirect('index.php?controller=order&action=cart');
        }

        // Lưu checkout cart vào session (chỉ sản phẩm đã chọn)
        $_SESSION['checkout_cart'] = $checkoutCart;
        redirect('index.php?controller=order&action=checkout');
    }

    // === CHECKOUT ===
    public function checkoutAction() {
        requireLogin();

        // Dùng checkout_cart (sản phẩm đã chọn) thay vì toàn bộ cart
        $cart = $_SESSION['checkout_cart'] ?? $_SESSION['cart'] ?? [];
        if (empty($cart)) { setFlash('warning', 'Giỏ hàng trống.'); redirect('index.php?controller=order&action=cart'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $address = sanitize($_POST['shipping_address'] ?? '');
            $shippingName = sanitize($_POST['shipping_name'] ?? '');
            $shippingPhone = sanitize($_POST['shipping_phone'] ?? '');
            $method = sanitize($_POST['payment_method'] ?? 'COD');

            // Tính tổng chỉ từ sản phẩm đã chọn
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            $promoId = $_SESSION['promo_id'] ?? null;
            $discount = $_SESSION['promo_discount'] ?? 0;
            $total = max(0, $total - $discount);

            $orderId = $this->orderModel->insertOrder([
                'user_id' => currentUserId(), 'promo_id' => $promoId, 'total_amount' => $total,
                'payment_method' => $method, 'payment_status' => 0, 'shipping_address' => $address
            ]);
            $this->detailModel->insertDetails($orderId, $cart);

            // Update stock
            foreach ($cart as $item) {
                $this->bookModel->updateStock($item['book_id'], $item['quantity']);
            }
            // Decrease promo quantity
            if ($promoId) $this->promoModel->decreaseQuantity($promoId);

            // Xóa sản phẩm đã thanh toán khỏi giỏ hàng chính
            foreach ($cart as $bookId => $item) {
                unset($_SESSION['cart'][$bookId]);
            }
            // Xóa checkout_cart tạm
            unset($_SESSION['checkout_cart']);

            if ($method === 'VNPay') {
                $_SESSION['cart_backup'] = $cart;
                $_SESSION['pending_vnpay_order_id'] = $orderId;
                unset($_SESSION['promo_id'], $_SESSION['promo_code'], $_SESSION['promo_discount']);
                NotificationModel::notifyOrderPlaced(currentUserId(), $orderId, $total);

                $vnpay = new VNPayService();
                $paymentUrl = $vnpay->createPaymentUrl($orderId, $total);
                redirectFull($paymentUrl);
            } else {
                unset($_SESSION['promo_id'], $_SESSION['promo_code'], $_SESSION['promo_discount']);
                // Nếu giỏ hàng chính rỗng, xóa luôn
                if (empty($_SESSION['cart'])) {
                    unset($_SESSION['cart']);
                    $cartModel = new CartModel();
                    $cartModel->clearCart(currentUserId());
                }
                NotificationModel::notifyOrderPlaced(currentUserId(), $orderId, $total);

                setFlash('success', 'Đặt hàng thành công! Mã đơn hàng: #' . $orderId);
                redirect('index.php?controller=order&action=checkoutSuccess&id=' . $orderId);
            }
        }

        require_once BASE_PATH . 'models/UserModel.php';
        $userModel = new UserModel();
        $user = $userModel->getById(currentUserId());
        $pageTitle = 'Thanh toán';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/checkout/index.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function vnpayReturnAction() {
        $vnpay = new VNPayService();
        // TxnRef format: orderId_timestamp → tách lấy orderId
        $txnRef = $_GET['vnp_TxnRef'] ?? '';
        $orderId = intval(explode('_', $txnRef)[0]);
        $order = $this->orderModel->getOrderById($orderId);

        if ($vnpay->validateSignature($_GET)) {
            $responseCode = $_GET['vnp_ResponseCode'] ?? '';
            if ($responseCode === '00') {
                // === THANH TOÁN THÀNH CÔNG ===
                $this->orderModel->updatePaymentStatus($orderId, 1);
                NotificationModel::notifyPaymentSuccess($order['user_id'] ?? currentUserId(), $orderId);

                // XÓA giỏ hàng vì thanh toán đã thành công
                unset($_SESSION['cart'], $_SESSION['cart_backup'], $_SESSION['pending_vnpay_order_id']);
                $cartModel = new CartModel();
                if (isLoggedIn()) {
                    $cartModel->clearCart(currentUserId());
                }

                setFlash('success', 'Thanh toán VNPay thành công!');
                redirect('index.php?controller=order&action=checkoutSuccess&id=' . $orderId);
            } else {
                // === THANH TOÁN THẤT BẠI / HỦY ===
                $this->orderModel->updateOrderStatus($orderId, 4);

                // Hoàn trả stock vì chưa thanh toán
                $items = $this->detailModel->getDetailsByOrder($orderId);
                foreach ($items as $item) {
                    $this->bookModel->restoreStock($item['book_id'], $item['quantity']);
                }

                // Khôi phục giỏ hàng từ backup
                if (!empty($_SESSION['cart_backup'])) {
                    $_SESSION['cart'] = $_SESSION['cart_backup'];
                }
                unset($_SESSION['cart_backup'], $_SESSION['pending_vnpay_order_id']);

                setFlash('danger', 'Thanh toán thất bại hoặc đã bị hủy. Sản phẩm vẫn còn trong giỏ hàng của bạn.');
                redirect('index.php?controller=order&action=cart');
            }
        } else {
            // === CHỮ KÝ KHÔNG HỢP LỆ ===
            $this->orderModel->updateOrderStatus($orderId, 4);

            // Hoàn trả stock
            $items = $this->detailModel->getDetailsByOrder($orderId);
            foreach ($items as $item) {
                $this->bookModel->restoreStock($item['book_id'], $item['quantity']);
            }

            // Khôi phục giỏ hàng từ backup
            if (!empty($_SESSION['cart_backup'])) {
                $_SESSION['cart'] = $_SESSION['cart_backup'];
            }
            unset($_SESSION['cart_backup'], $_SESSION['pending_vnpay_order_id']);

            setFlash('danger', 'Chữ ký không hợp lệ. Giao dịch bị từ chối. Sản phẩm vẫn còn trong giỏ hàng.');
            redirect('index.php?controller=order&action=cart');
        }
    }

    public function checkoutSuccessAction() {
        $orderId = intval($_GET['id'] ?? 0);
        $order = $this->orderModel->getOrderById($orderId);
        $pageTitle = 'Đặt hàng thành công';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/checkout/success.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function checkoutFailedAction() {
        $orderId = intval($_GET['id'] ?? 0);
        $pageTitle = 'Thanh toán thất bại';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/checkout/failed.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    // === USER ORDERS ===
    public function myOrdersAction() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
            $oid = intval($_POST['cancel_order']);
            $order = $this->orderModel->getOrderById($oid);
            if ($order && $order['user_id'] == currentUserId() && $order['order_status'] == 0) {
                $this->orderModel->updateOrderStatus($oid, 4);
                setFlash('success', 'Hủy đơn hàng thành công.');
            } else {
                setFlash('danger', 'Đơn hàng đang được giao, không thể hủy!');
            }
            redirect('index.php?controller=order&action=myOrders');
        }
        $orders = $this->orderModel->getOrdersByUser(currentUserId());
        $pageTitle = 'Đơn hàng của tôi';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/account/orders.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function orderDetailAction() {
        requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $order = $this->orderModel->getOrderById($id);
        if (!$order || ($order['user_id'] != currentUserId() && !isAdmin())) {
            setFlash('danger', 'Đơn hàng không tồn tại.');
            redirect('index.php?controller=order&action=myOrders');
        }
        $items = $this->detailModel->getDetailsByOrder($id);
        $pageTitle = 'Chi tiết đơn hàng #' . $id;
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/account/order_detail.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function historyAction() {
        requireLogin();
        $orders = $this->orderModel->getCompletedOrdersByUser(currentUserId());
        $orderDetails = [];
        foreach ($orders as $order) {
            $orderDetails[$order['id']] = $this->detailModel->getDetailsByOrder($order['id']);
        }
        $pageTitle = 'Lịch sử mua hàng';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/account/orders.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    // === ADMIN ORDERS ===
    public function adminOrdersAction() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oid = intval($_POST['order_id'] ?? 0);
            $act = $_POST['order_action'] ?? '';
            $order = $this->orderModel->getOrderById($oid);
            $ownerId = $order ? $order['user_id'] : null;
            if ($act === 'approve') {
                $this->orderModel->updateOrderStatus($oid, 2);
                if ($ownerId) NotificationModel::notifyOrderApproved($ownerId, $oid);
                setFlash('success', 'Đã duyệt đơn hàng #' . $oid);
            } elseif ($act === 'deliver') {
                $this->orderModel->updateOrderStatus($oid, 3);
                if ($ownerId) NotificationModel::notifyOrderDelivered($ownerId, $oid);
                setFlash('success', 'Đã cập nhật trạng thái giao hàng.');
            } elseif ($act === 'cancel') {
                $this->orderModel->updateOrderStatus($oid, 4);
                if ($ownerId) NotificationModel::notifyOrderCancelled($ownerId, $oid);
                setFlash('success', 'Đã hủy đơn hàng #' . $oid);
            }
            redirect('index.php?controller=order&action=adminOrders');
        }
        $statusFilter = isset($_GET['status']) ? intval($_GET['status']) : null;
        $orders = $this->orderModel->getAllOrders($statusFilter);
        $pageTitle = 'Quản lý đơn hàng'; $controller = 'order'; $action = 'adminOrders';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/orders.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }

    public function adminOrderDetailAction() {
        requireAdmin();
        $id = intval($_GET['id'] ?? 0);
        $order = $this->orderModel->getOrderById($id);
        $items = $this->detailModel->getDetailsByOrder($id);
        $pageTitle = 'Chi tiết đơn hàng #' . $id; $controller = 'order'; $action = 'adminOrders';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/order_detail.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }
}
