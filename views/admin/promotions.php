<div class="admin-header">
    <h2><i class="fas fa-tags"></i> Quản lý khuyến mãi</h2>
    <a href="<?= url('promotion','manage') ?>" class="btn btn-primary" id="btnAddNew" onclick="showAddForm(event)"><i class="fas fa-plus"></i> Thêm mã mới</a>
</div>
<div class="d-flex gap-2 flex-wrap">
    <!-- Form thêm/sửa: mặc định ẩn, chỉ hiện khi nhấn nút hoặc đang edit -->
    <div class="card" style="flex:1;min-width:300px;padding:20px;<?= $editPromo ? '' : 'display:none' ?>" id="promoFormCard">
        <h3 class="mb-2"><?= $editPromo ? 'Sửa mã' : 'Thêm mã mới' ?></h3>
        <form method="POST">
            <?php if($editPromo): ?><input type="hidden" name="id" value="<?= $editPromo['id'] ?>"><?php endif; ?>
            <div class="form-group"><label>Mã khuyến mãi *</label><input type="text" name="code" class="form-control" required style="text-transform:uppercase" value="<?= $editPromo ? $editPromo['code'] : '' ?>"></div>
            <div class="form-group"><label>Giá trị giảm (VNĐ) *</label><input type="number" name="discount_value" class="form-control" required min="0" value="<?= $editPromo ? $editPromo['discount_value'] : '' ?>"></div>
            <div class="form-group"><label>Số lượng *</label><input type="number" name="quantity" class="form-control" required min="0" value="<?= $editPromo ? $editPromo['quantity'] : '' ?>"></div>
            <div class="d-flex gap-1">
                <div class="form-group" style="flex:1"><label>Bắt đầu</label><input type="datetime-local" name="start_date" class="form-control" required value="<?= $editPromo ? date('Y-m-d\TH:i', strtotime($editPromo['start_date'])) : '' ?>"></div>
                <div class="form-group" style="flex:1"><label>Kết thúc</label><input type="datetime-local" name="end_date" class="form-control" required value="<?= $editPromo ? date('Y-m-d\TH:i', strtotime($editPromo['end_date'])) : '' ?>"></div>
            </div>
            <?php if($editPromo): ?><div class="form-group"><label>Trạng thái</label><select name="status" class="form-control"><option value="1" <?= $editPromo['status']?'selected':'' ?>>Active</option><option value="0" <?= !$editPromo['status']?'selected':'' ?>>Inactive</option></select></div><?php endif; ?>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $editPromo ? 'Cập nhật' : 'Thêm' ?></button>
            <button type="button" class="btn btn-outline" onclick="hideForm()">Hủy</button>
        </form>
    </div>
    <div class="card" style="flex:2;min-width:400px"><div class="table-responsive"><table>
        <thead><tr><th>Mã</th><th>Giá trị</th><th>SL còn</th><th>Thời gian</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
        <tbody><?php foreach($promotions as $p): ?>
            <tr><td><strong><?= $p['code'] ?></strong></td><td><?= formatPrice($p['discount_value']) ?></td><td><?= $p['quantity'] ?></td>
            <td style="font-size:.82rem"><?= date('d/m/Y',strtotime($p['start_date'])) ?> - <?= date('d/m/Y',strtotime($p['end_date'])) ?></td>
            <td><span class="badge <?= $p['status']?'badge-success':'badge-danger' ?>"><?= $p['status']?'Active':'Inactive' ?></span></td>
            <td><a href="<?= url('promotion','manage',['edit'=>$p['id']]) ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
            <a href="<?= url('promotion','manage',['delete'=>$p['id']]) ?>" class="btn btn-sm <?= $p['status'] ? 'btn-danger' : 'btn-success' ?>" data-confirm="<?= $p['status'] ? 'Vô hiệu hóa mã này?' : 'Kích hoạt lại mã này?' ?>"><i class="fas <?= $p['status'] ? 'fa-ban' : 'fa-check-circle' ?>"></i></a>
            <a href="<?= url('promotion','manage',['destroy'=>$p['id']]) ?>" class="btn btn-sm btn-danger" data-confirm="⚠️ XÓA VĨNH VIỄN mã '<?= $p['code'] ?>'? Hành động này không thể hoàn tác!"><i class="fas fa-trash"></i></a></td></tr>
        <?php endforeach; ?></tbody>
    </table></div></div>
</div>
<script>
function showAddForm(e) {
    if (e) e.preventDefault();
    const card = document.getElementById('promoFormCard');
    card.style.display = '';
    card.querySelector('h3').textContent = 'Thêm mã mới';
    card.querySelector('form').reset();
    // Xóa hidden input id nếu có (chuyển từ edit sang add)
    const hiddenId = card.querySelector('input[name="id"]');
    if (hiddenId) hiddenId.remove();
    // Xóa select trạng thái nếu có
    const statusGroup = card.querySelector('select[name="status"]');
    if (statusGroup) statusGroup.closest('.form-group').remove();
    // Đổi nút submit
    card.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Thêm';
}
function hideForm() {
    const card = document.getElementById('promoFormCard');
    card.style.display = 'none';
    // Nếu đang edit, reload để reset form
    if (window.location.search.includes('edit=')) {
        window.location.href = '<?= url('promotion','manage') ?>';
    }
}
</script>
