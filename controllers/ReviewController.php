<?php
require_once BASE_PATH . 'models/ReviewModel.php';

class ReviewController {
    private $model;
    public function __construct() { $this->model = new ReviewModel(); }

    public function submitAction() {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = intval($_POST['order_id'] ?? 0);
            $bookId = intval($_POST['book_id'] ?? 0);
            $rating = intval($_POST['rating'] ?? 0);
            $comment = sanitize($_POST['comment'] ?? '');

            if ($rating < 1 || $rating > 5) {
                setFlash('danger', 'Vui lòng chọn số sao (1-5).');
            } elseif (!$this->model->checkCanReview(currentUserId(), $orderId, $bookId)) {
                setFlash('danger', 'Bạn không thể đánh giá sản phẩm này.');
            } else {
                $this->model->insertReview([
                    'user_id' => currentUserId(), 'book_id' => $bookId,
                    'order_id' => $orderId, 'rating' => $rating, 'comment' => $comment
                ]);
                setFlash('success', 'Cảm ơn bạn đã đánh giá!');
            }
        }
        redirect('index.php?controller=order&action=orderDetail&id=' . ($orderId ?? 0));
    }
}
