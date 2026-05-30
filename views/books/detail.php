<div class="container mt-3">
    <div class="book-detail">
        <div>
            <img class="book-image" src="<?= BASE_URL ?>public/uploads/<?= $book['image'] ?>" alt="<?= sanitize($book['title']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
        </div>
        <div class="book-info">
            <span class="badge badge-primary mb-1"><?= sanitize($book['category_name']) ?></span>
            <h1><?= sanitize($book['title']) ?></h1>
            <div class="book-meta">Tác giả: <strong><?= sanitize($book['author']) ?></strong></div>
            <?php if ($ratingInfo['count'] > 0): ?>
                <div class="book-rating mb-1">
                    <span class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?= $i <= round($ratingInfo['avg_rating']) ? '' : 'empty' ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span style="color:var(--text-secondary);font-size:.88rem">(<?= $ratingInfo['count'] ?> đánh giá)</span>
                </div>
            <?php endif; ?>
            <div class="price-tag"><?= formatPrice($book['price']) ?></div>
            <div class="stock">
                <?php if ($book['stock'] > 0): ?>
                    <i class="fas fa-check-circle"></i> Còn <?= $book['stock'] ?> cuốn
                <?php else: ?>
                    <span style="color:var(--danger)"><i class="fas fa-times-circle"></i> Hết hàng</span>
                <?php endif; ?>
            </div>
            <div class="description"><?= nl2br(sanitize($book['description'])) ?></div>
            <?php if ($book['stock'] > 0): ?>
                <div class="actions">
                    <form method="POST" action="<?= url('order', 'addToCart') ?>" style="display:inline">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-outline btn-lg"><i class="fas fa-cart-plus"></i> Thêm vào giỏ</button>
                    </form>
                    <form method="POST" action="<?= url('order', 'buyNow') ?>" style="display:inline">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-bolt"></i> Mua ngay</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews -->
    <section class="section">
        <h2 class="section-title"><i class="fas fa-comments"></i> Đánh giá từ khách hàng</h2>
        <?php if (empty($reviews)): ?>
            <p style="color:var(--text-secondary)">Chưa có đánh giá nào cho sách này.</p>
        <?php else: ?>
            <div class="review-list">
                <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <span class="review-user"><?= sanitize($review['user_name']) ?></span>
                                <div class="stars" style="font-size:.82rem">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $review['rating'] ? '' : 'empty' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <span class="review-date"><?= date('d/m/Y', strtotime($review['created_at'])) ?></span>
                        </div>
                        <p style="font-size:.9rem;color:var(--text-secondary)"><?= nl2br(sanitize($review['comment'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Related Books -->
    <?php if (!empty($relatedBooks)): ?>
    <section class="section">
        <h2 class="section-title"><i class="fas fa-book"></i> Sách cùng thể loại</h2>
        <div class="book-grid">
            <?php foreach ($relatedBooks as $rb): if ($rb['id'] == $book['id']) continue; ?>
                <a href="<?= url('book', 'detail', ['id' => $rb['id']]) ?>" class="card book-card">
                    <img class="book-img" src="<?= BASE_URL ?>public/uploads/<?= $rb['image'] ?>" alt="<?= sanitize($rb['title']) ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                    <div class="card-body">
                        <div class="book-title"><?= sanitize($rb['title']) ?></div>
                        <div class="book-author"><?= sanitize($rb['author']) ?></div>
                        <span class="book-price"><?= formatPrice($rb['price']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>
