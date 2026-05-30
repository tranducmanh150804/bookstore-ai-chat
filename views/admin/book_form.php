<div class="admin-header"><h2><i class="fas fa-<?= $editBook ? 'edit' : 'plus' ?>"></i> <?= $editBook ? 'Sửa sách' : 'Thêm sách mới' ?></h2></div>
<div class="card" style="max-width:700px;padding:28px">
    <form method="POST" action="<?= url('book','adminAddBook') ?>" enctype="multipart/form-data">
        <?php if($editBook): ?><input type="hidden" name="book_id" value="<?= $editBook['id'] ?>"><?php endif; ?>
        <div class="form-group"><label>Danh mục *</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($editBook && $editBook['category_id']==$c['id'])?'selected':'' ?>><?= sanitize($c['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Tên sách *</label><input type="text" name="title" class="form-control" required value="<?= $editBook ? sanitize($editBook['title']) : '' ?>"></div>
        <div class="form-group"><label>Tác giả *</label><input type="text" name="author" class="form-control" required value="<?= $editBook ? sanitize($editBook['author']) : '' ?>"></div>
        <div class="d-flex gap-1">
            <div class="form-group" style="flex:1"><label>Giá (VNĐ) *</label><input type="number" name="price" class="form-control" required min="0" value="<?= $editBook ? $editBook['price'] : '' ?>"></div>
            <div class="form-group" style="flex:1"><label>Tồn kho *</label><input type="number" name="stock" class="form-control" required min="0" value="<?= $editBook ? $editBook['stock'] : '' ?>"></div>
        </div>
        <div class="form-group"><label>Ảnh bìa</label><input type="file" name="image" class="form-control" accept="image/*">
            <?php if($editBook && $editBook['image']): ?><img src="<?= BASE_URL ?>public/uploads/<?= $editBook['image'] ?>" style="width:80px;margin-top:8px;border-radius:4px"><?php endif; ?>
        </div>
        <div class="form-group"><label>Mô tả</label><textarea name="description" class="form-control"><?= $editBook ? sanitize($editBook['description']) : '' ?></textarea></div>
        <div class="form-group"><label><i class="fas fa-robot"></i> Từ khóa AI (cách nhau bằng dấu phẩy)</label><input type="text" name="ai_keywords" class="form-control" placeholder="VD: kinh doanh, làm giàu, đầu tư" value="">
            <small style="color:var(--text-secondary)">Các từ khóa giúp Chatbot AI tìm được sách này khi khách hỏi.</small>
        </div>
        <div class="d-flex gap-1">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editBook ? 'Cập nhật' : 'Thêm sách' ?></button>
            <a href="<?= url('book','adminManageBook') ?>" class="btn btn-outline">Hủy</a>
        </div>
    </form>
</div>
