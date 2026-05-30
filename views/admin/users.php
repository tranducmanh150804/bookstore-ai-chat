<div class="admin-header"><h2><i class="fas fa-users"></i> Quản lý người dùng</h2></div>
<div class="card"><div class="table-responsive"><table>
    <thead><tr><th>ID</th><th>Tên</th><th>Email</th><th>SĐT</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>
    <tbody>
    <?php foreach($users as $u): ?>
        <tr><td><?= $u['id'] ?></td><td><strong><?= sanitize($u['name']) ?></strong></td><td><?= sanitize($u['email']) ?></td><td><?= sanitize($u['phone'] ?? 'N/A') ?></td>
        <td><span class="badge <?= $u['status'] ? 'badge-success' : 'badge-danger' ?>"><?= $u['status'] ? 'Active' : 'Banned' ?></span></td>
        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
        <td>
            <div class="d-flex gap-1">
                <form method="POST" style="display:inline"><input type="hidden" name="user_id" value="<?= $u['id'] ?>"><button class="btn btn-sm <?= $u['status'] ? 'btn-danger' : 'btn-success' ?>" data-confirm="<?= $u['status'] ? 'Khóa' : 'Mở khóa' ?> tài khoản này?"><?= $u['status'] ? '<i class="fas fa-ban"></i> Khóa' : '<i class="fas fa-unlock"></i> Mở' ?></button></form>
                <form method="POST" style="display:inline"><input type="hidden" name="delete_user_id" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-danger" data-confirm="⚠️ XÓA VĨNH VIỄN tài khoản '<?= sanitize($u['name']) ?>'? Hành động này không thể hoàn tác!"><i class="fas fa-trash"></i> Xóa</button></form>
            </div>
        </td></tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>
