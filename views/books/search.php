<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-search"></i> <?= $keyword ? 'Kết quả: "' . sanitize($keyword) . '"' : 'Tất cả sách' ?></h1>

    <!-- Filters -->
    <form method="GET" class="d-flex gap-1 flex-wrap mb-3 align-center">
        <input type="hidden" name="controller" value="book">
        <input type="hidden" name="action" value="search">
        <input type="text" name="keyword" class="form-control" style="max-width:300px" placeholder="Tìm kiếm..." value="<?= sanitize($keyword) ?>">
        <select name="category_id" class="form-control" style="max-width:200px">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" class="form-control" style="max-width:180px">
            <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Mới nhất</option>
            <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
            <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Lọc</button>
    </form>

    <!-- Results -->
    <?php if (empty($books)): ?>
        <div class="text-center mt-3" style="padding:48px 0;">
            <i class="fas fa-search" style="font-size:3rem;color:var(--text-light);margin-bottom:16px;display:block"></i>
            <p style="font-size:1.1rem;color:var(--text-secondary)">Không tìm thấy sách nào phù hợp.</p>
            <a href="<?= url('book', 'search') ?>" class="btn btn-outline mt-2">Xem tất cả sách</a>
        </div>
    <?php else: ?>
        <p style="color:var(--text-secondary);margin-bottom:16px">Tìm thấy <strong><?= count($books) ?></strong> cuốn sách</p>
        <div class="book-grid">
            <?php foreach ($books as $book): ?>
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
    <?php endif; ?>
</div>
