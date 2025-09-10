<!-- v_user_reset.php -->
<div class="auth-container">
    <div class="text-center mb-4">
        <h2>Đặt lại mật khẩu</h2>
        <p class="text-muted">Nhập mật khẩu mới cho tài khoản: <strong><?= htmlspecialchars($tokenData['phone']) ?></strong></p>
    </div>
    
    <form action="?mod=user&act=post-reset" method="post" class="auth-form">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        
        <div class="mb-3">
            <input type="password" class="form-control" name="MatKhauMoi" placeholder="Mật khẩu mới" required>
        </div>
        
        <div class="mb-3">
            <input type="password" class="form-control" name="MatKhauMoi2" placeholder="Xác nhận mật khẩu mới" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Đổi mật khẩu</button>
        
        <div class="text-center mt-3">
            <a href="?mod=user&act=login" class="text-decoration-none">← Quay lại đăng nhập</a>
        </div>
        
        <?php if (isset($_SESSION['alert'])): ?>
            <div class="alert alert-danger mt-3"><?= $_SESSION['alert'] ?></div>
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success mt-3"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
    </form>
</div>

<style>
.auth-container {
    max-width: 400px;
    margin: 2rem auto;
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.auth-form .form-control {
    border-radius: 25px;
    padding: 0.8rem 1.2rem;
    border: 2px solid #e9ecef;
}

.auth-form .form-control:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.auth-form .btn {
    border-radius: 25px;
    padding: 0.8rem;
    font-weight: bold;
}
</style>