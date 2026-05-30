<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-user-plus"></i> Đăng ký tài khoản</h2>
        <p class="subtitle">Tạo tài khoản để mua sách và sử dụng Chatbot AI</p>
        <form method="POST" action="<?= url('user', 'register') ?>">
            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> Họ và tên *</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Nhập họ tên" required value="<?= isset($_POST['name']) ? sanitize($_POST['name']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email" required value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="phone"><i class="fas fa-phone"></i> Số điện thoại</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="Nhập SĐT" value="<?= isset($_POST['phone']) ? sanitize($_POST['phone']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mật khẩu * (tối thiểu 6 ký tự)</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required minlength="6">
            </div>
            <div class="form-group">
                <label for="confirm_password"><i class="fas fa-lock"></i> Xác nhận mật khẩu *</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">
                <i class="fas fa-user-plus"></i> Đăng ký
            </button>
        </form>
        <p class="text-center mt-2" style="font-size:.9rem;">
            Đã có tài khoản? <a href="<?= url('user', 'login') ?>"><strong>Đăng nhập</strong></a>
        </p>
    </div>
</div>
