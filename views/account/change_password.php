<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-key"></i> Đổi mật khẩu</h1>
    <div class="card" style="max-width:500px;padding:28px">
        <form method="POST" action="<?= url('user', 'changePassword') ?>">
            <div class="form-group"><label>Mật khẩu hiện tại</label><input type="password" name="old_password" class="form-control" required></div>
            <div class="form-group"><label>Mật khẩu mới (tối thiểu 6 ký tự)</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
            <div class="form-group"><label>Xác nhận mật khẩu mới</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Đổi mật khẩu</button>
        </form>
    </div>
</div>
