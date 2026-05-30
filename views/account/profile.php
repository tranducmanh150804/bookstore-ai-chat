<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-user-edit"></i> Quản lý tài khoản</h1>
    <div class="card" style="max-width:600px;padding:28px">
        <form method="POST" action="<?= url('user', 'profile') ?>">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" readonly style="background:#f5f5f5">
            </div>
            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>" placeholder="Nhập SĐT">
            </div>
            <div class="form-group">
                <label>Địa chỉ mặc định</label>
                <textarea name="address" class="form-control" placeholder="Nhập địa chỉ"><?= sanitize($user['address'] ?? '') ?></textarea>
            </div>
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu thay đổi</button>
                <a href="<?= url('user', 'changePassword') ?>" class="btn btn-outline"><i class="fas fa-key"></i> Đổi mật khẩu</a>
            </div>
        </form>
    </div>
</div>
