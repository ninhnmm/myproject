<!-- v_user_forgot.php -->
<div class="auth-container">
    <div class="text-center mb-4">
        <h2>Quên mật khẩu</h2>
        <p class="text-muted">Nhập số điện thoại để lấy lại mật khẩu</p>
    </div>
    
    <form action="?mod=user&act=post-forgot" method="post" class="auth-form">
        <div class="mb-3">
            <input type="text" class="form-control" name="SoDienThoai" placeholder="Số điện thoại" 
                   value="<?= htmlspecialchars($_SESSION['old_data']['SoDienThoai'] ?? '') ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Gửi mã xác nhận</button>
        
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

<?php unset($_SESSION['old_data']); ?>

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