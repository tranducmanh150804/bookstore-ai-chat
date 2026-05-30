<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-sign-in-alt"></i> Đăng nhập</h2>
        <p class="subtitle">Chào mừng bạn quay trở lại BookStore</p>
        <form method="POST" action="<?= url('user', 'login') ?>">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email của bạn" required value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
                <i class="fas fa-sign-in-alt"></i> Đăng nhập
            </button>
        </form>
        <p class="text-center mt-2" style="font-size:.9rem;">
            Chưa có tài khoản? <a href="<?= url('user', 'register') ?>"><strong>Đăng ký ngay</strong></a>
        </p>
    </div>
</div>
