<?php
require_once BASE_PATH . 'models/BookModel.php';
require_once BASE_PATH . 'models/CategoryModel.php';
require_once BASE_PATH . 'models/ReviewModel.php';

class BookController {
    private $bookModel, $catModel, $reviewModel;
    public function __construct() {
        $this->bookModel = new BookModel();
        $this->catModel = new CategoryModel();
        $this->reviewModel = new ReviewModel();
    }

    public function homeAction() {
        $categories = $this->catModel->getAllCategories();
        $newBooks = $this->bookModel->getAllVisibleBooks(8);
        $pageTitle = 'Trang chủ';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/home/index.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function detailAction() {
        $id = intval($_GET['id'] ?? 0);
        $book = $this->bookModel->getBookById($id);
        if (!$book) { setFlash('danger', 'Sách không tồn tại.'); redirect('index.php?controller=book&action=home'); }
        $reviews = $this->reviewModel->getReviewsByBook($id);
        $ratingInfo = $this->bookModel->getAverageRating($id);
        $relatedBooks = $this->bookModel->getByCategory($book['category_id'], 4);
        $pageTitle = $book['title'];
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/books/detail.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function searchAction() {
        $keyword = sanitize($_GET['keyword'] ?? '');
        $categoryId = intval($_GET['category_id'] ?? 0);
        $sort = sanitize($_GET['sort'] ?? 'newest');
        $books = $this->bookModel->searchByKeyword($keyword, $categoryId ?: null, $sort);
        $categories = $this->catModel->getAllCategories();
        $pageTitle = $keyword ? "Tìm kiếm: $keyword" : 'Tất cả sách';
        include BASE_PATH . 'views/layouts/header.php';
        include BASE_PATH . 'views/books/search.php';
        include BASE_PATH . 'views/layouts/footer.php';
    }

    public function adminManageBookAction() {
        requireAdmin();
        if (isset($_GET['toggle'])) {
            $this->bookModel->toggleStatus(intval($_GET['toggle']));
            setFlash('success', 'Đã cập nhật trạng thái sách.');
            redirect('index.php?controller=book&action=adminManageBook');
        }
        if (isset($_GET['delete'])) {
            $result = $this->bookModel->permanentDelete(intval($_GET['delete']));
            if ($result) {
                setFlash('success', 'Đã xóa sách vĩnh viễn.');
            } else {
                setFlash('danger', 'Không thể xóa sách này vì đã có đơn hàng liên quan. Bạn chỉ có thể ẩn sách.');
            }
            redirect('index.php?controller=book&action=adminManageBook');
        }
        $books = $this->bookModel->getAllBooks();
        $pageTitle = 'Quản lý sách'; $controller = 'book'; $action = 'adminManageBook';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/books.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }

    public function adminAddBookAction() {
        requireAdmin();
        $categories = $this->catModel->getAllCategories();
        $editBook = null;
        if (isset($_GET['id'])) {
            $editBook = $this->bookModel->getBookById(intval($_GET['id']));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => intval($_POST['category_id']),
                'title' => sanitize($_POST['title']),
                'author' => sanitize($_POST['author']),
                'price' => floatval($_POST['price']),
                'stock' => intval($_POST['stock']),
                'description' => $_POST['description'] ?? ''
            ];
            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $img = uploadImage($_FILES['image']);
                if ($img) $data['image'] = $img;
            }
            $keywords = trim($_POST['ai_keywords'] ?? '');
            if (isset($_POST['book_id']) && $_POST['book_id']) {
                // Update
                $bookId = intval($_POST['book_id']);
                $this->bookModel->updateBook($bookId, $data);
                setFlash('success', 'Cập nhật sách thành công!');
            } else {
                // Insert
                $bookId = $this->bookModel->insertBook($data);
                setFlash('success', 'Thêm sách và cập nhật AI thành công!');
            }
            redirect('index.php?controller=book&action=adminManageBook');
        }
        $pageTitle = $editBook ? 'Sửa sách' : 'Thêm sách mới';
        $controller = 'book'; $action = 'adminAddBook';
        include BASE_PATH . 'views/layouts/admin_layout.php';
        include BASE_PATH . 'views/admin/book_form.php';
        include BASE_PATH . 'views/layouts/admin_footer.php';
    }
}
