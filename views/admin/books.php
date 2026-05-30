<div class="admin-header"><h2><i class="fas fa-book"></i> Quản lý sách</h2><a href="<?= url('book','adminAddBook') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm sách</a></div>
<div class="card"><div class="table-responsive"><table>
    <thead><tr><th>ID</th><th>Ảnh</th><th>Tên sách</th><th>Tác giả</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
    <tbody>
    <?php foreach($books as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><img src="<?= BASE_URL ?>public/uploads/<?= $b['image'] ?>" style="width:40px;height:54px;object-fit:cover;border-radius:4px" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'"></td>
            <td><strong><?= sanitize($b['title']) ?></strong></td>
            <td><?= sanitize($b['author']) ?></td>
            <td><span class="badge badge-primary"><?= sanitize($b['category_name'] ?? 'N/A') ?></span></td>
            <td><?= formatPrice($b['price']) ?></td>
            <td><?= $b['stock'] <= 10 ? '<span style="color:var(--danger);font-weight:700">'.$b['stock'].'</span>' : $b['stock'] ?></td>
            <td><span class="badge <?= $b['status'] ? 'badge-success' : 'badge-danger' ?>"><?= $b['status'] ? 'Hiển thị' : 'Ẩn' ?></span></td>
            <td>
                <a href="<?= url('book','adminAddBook',['id'=>$b['id']]) ?>" class="btn btn-sm btn-secondary" title="Sửa"><i class="fas fa-edit"></i></a>
                <?php if ($b['status']): ?>
                    <a href="<?= url('book','adminManageBook',['toggle'=>$b['id']]) ?>" class="btn btn-sm btn-danger" data-confirm="Ẩn sách này?" title="Ẩn"><i class="fas fa-eye-slash"></i></a>
                <?php else: ?>
                    <a href="<?= url('book','adminManageBook',['toggle'=>$b['id']]) ?>" class="btn btn-sm btn-success" data-confirm="Hiện lại sách này?" title="Hiện"><i class="fas fa-eye"></i></a>
                <?php endif; ?>
                <a href="<?= url('book','adminManageBook',['delete'=>$b['id']]) ?>" class="btn btn-sm btn-danger" data-confirm="⚠️ XÓA VĨNH VIỄN sách '<?= sanitize($b['title']) ?>'? Hành động này không thể hoàn tác!" title="Xóa vĩnh viễn"><i class="fas fa-trash"></i></a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>
