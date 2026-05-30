<section class="hero">
    <div class="container">
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap; margin-top:-30px;">
            <h1 style="margin:0;">Khám phá thế giới sách</h1>
            <img src="public/images/Book_while.png" alt="" style="width:70px;">
        </div>
        <p>Hàng ngàn cuốn sách chất lượng đang chờ bạn. Hãy thử hỏi AI của chúng tôi để tìm cuốn sách phù hợp nhất!</p>
        <div class="d-flex gap-1">
            <a href="<?= url('book', 'search') ?>" class="btn btn-primary btn-lg"><i class="fas fa-search"></i> Tìm sách</a>
            <button onclick="document.getElementById('chatbot-toggle').click()" class="btn btn-secondary btn-lg"><i class="fas fa-robot"></i> Hỏi AI</button>
        </div>
    </div>
</section>

<div class="container">
    <!-- Categories -->
    <section class="section">
        <h2 class="section-title"><i class="fas fa-th-large"></i> Danh mục sách</h2>
        <div class="category-chips">
            <a href="<?= url('book', 'search') ?>" class="chip active">Tất cả</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= url('book', 'search', ['category_id' => $cat['id']]) ?>" class="chip">
                    <?= sanitize($cat['name']) ?> <span style="font-size:.75rem;opacity:.7">(<?= $cat['book_count'] ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- New Books -->
    <section class="section">
        <h2 class="section-title"><i class="fas fa-star"></i> Sách mới nhất</h2>
        <div class="book-grid">
            <?php foreach ($newBooks as $book): ?>
                <a href="<?= url('book', 'detail', ['id' => $book['id']]) ?>" class="card book-card">
                    <img class="book-img" src="<?= BASE_URL ?>public/uploads/<?= $book['image'] ?>" alt="<?= sanitize($book['title']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                    <div class="card-body">
                        <div class="book-title"><?= sanitize($book['title']) ?></div>
                        <div class="book-author"><?= sanitize($book['author']) ?></div>
                        <div class="d-flex justify-between align-center">
                            <span class="book-price"><?= formatPrice($book['price']) ?></span>
                            <?php if ($book['stock'] > 0): ?>
                                <span class="badge badge-success">Còn hàng</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Hết hàng</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?= url('book', 'search') ?>" class="btn btn-outline">Xem tất cả sách <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <!-- Why choose us -->
    <section class="section">
        <h2 class="section-title"><i class="fas fa-heart"></i> Tại sao chọn BookStore?</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-robot"></i></div>
                <div><div class="stat-value">AI Chatbot</div><div class="stat-label">Gợi ý tra cứu nhanh chóng</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-shipping-fast"></i></div>
                <div><div class="stat-value">Giao hàng</div><div class="stat-label">Nhanh chóng toàn quốc</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-credit-card"></i></div>
                <div><div class="stat-value">VNPay</div><div class="stat-label">Thanh toán an toàn</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-tags"></i></div>
                <div><div class="stat-value">Ưu đãi</div><div class="stat-label">Giảm giá hấp dẫn</div></div>
            </div>
        </div>
    </section>
</div>
