<!-- v_user_login.php -->
<div class="auth-container">
    <h2 class="text-center mb-4">Đăng nhập</h2>
    <form action="?mod=user&act=post-login" method="post" class="auth-form">
        <div class="mb-3">
            <input type="text" class="form-control" name="SoDienThoai" placeholder="Số điện thoại" required>
        </div>
        
        <div class="mb-3">
            <input type="password" class="form-control" name="MatKhau" placeholder="Mật khẩu" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3">Đăng nhập</button>
        
        <div class="text-center">
            <a href="?mod=user&act=forgot-password" class="text-decoration-none">Quên mật khẩu?</a>
            <span class="mx-2">|</span>
            <a href="?mod=user&act=register" class="text-decoration-none">Đăng ký</a>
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

.auth-form a {
    color: var(--secondary-color, #3498db);
}

.auth-form a:hover {
    color: var(--primary-color, #2980b9);
}
</style>