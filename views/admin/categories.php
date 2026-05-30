<div class="admin-header"><h2><i class="fas fa-folder"></i> Quản lý danh mục</h2></div>
<div class="d-flex gap-2 flex-wrap">
    <div class="card" style="flex:1;min-width:300px;padding:20px">
        <h3 class="mb-2"><?= $editCat ? 'Sửa danh mục' : 'Thêm danh mục' ?></h3>
        <form method="POST">
            <?php if($editCat): ?><input type="hidden" name="id" value="<?= $editCat['id'] ?>"><?php endif; ?>
            <div class="form-group"><label>Tên danh mục *</label><input type="text" name="name" class="form-control" required value="<?= $editCat ? sanitize($editCat['name']) : '' ?>"></div>
            <div class="form-group"><label>Mô tả</label><textarea name="description" class="form-control"><?= $editCat ? sanitize($editCat['description']) : '' ?></textarea></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editCat ? 'Cập nhật' : 'Thêm' ?></button>
            <?php if($editCat): ?><a href="<?= url('category','manage') ?>" class="btn btn-outline">Hủy</a><?php endif; ?>
        </form>
    </div>
    <div class="card" style="flex:2;min-width:400px"><div class="table-responsive"><table>
        <thead><tr><th>ID</th><th>Tên</th><th>Số sách</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach($categories as $c): ?>
            <tr><td><?= $c['id'] ?></td><td><strong><?= sanitize($c['name']) ?></strong></td><td><span class="badge badge-info"><?= $c['book_count'] ?></span></td>
            <td><a href="<?= url('category','manage',['edit'=>$c['id']]) ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
            <a href="<?= url('category','manage',['delete'=>$c['id']]) ?>" class="btn btn-sm btn-danger" data-confirm="Xóa danh mục này?"><i class="fas fa-trash"></i></a></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div></div>
</div>
