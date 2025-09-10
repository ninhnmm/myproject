<?php
include_once './models/pdo.php';

function user_login($SoDienThoai, $MatKhau){
    $sql = "SELECT * FROM TaiKhoan WHERE SoDienThoai=? AND MatKhau=?";
    return pdo_getOne($sql, $SoDienThoai, md5($MatKhau));
}

function user_hasPhone($SoDienThoai){
    $sql = "SELECT * FROM TaiKhoan WHERE SoDienThoai=?";
    $user = pdo_getOne($sql, $SoDienThoai);
    return $user ? true : false;
}

function user_register($HoTen, $SoDienThoai, $MatKhau){
    $sql = "INSERT INTO TaiKhoan(`HoTen` , `SoDienThoai` , `MatKhau`)
    VALUES (?,?,?)";
    pdo_execute($sql, $HoTen, $SoDienThoai, md5($MatKhau));
}

function user_count()
{
    $sql = "SELECT COUNT(*) FROM taikhoan";
    return pdo_getValue($sql);
}

// ========== FUNCTIONS QUÊN MẬT KHẨU ==========

function user_getByPhone($SoDienThoai){
    $sql = "SELECT * FROM TaiKhoan WHERE SoDienThoai=?";
    return pdo_getOne($sql, $SoDienThoai);
}

function user_createResetToken($SoDienThoai){
    // Tạo token ngẫu nhiên
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+15 minutes')); // Hết hạn sau 15 phút
    
    // Lưu token vào session (thay thế cho database table)
    if (!isset($_SESSION['reset_tokens'])) {
        $_SESSION['reset_tokens'] = [];
    }
    
    $_SESSION['reset_tokens'][$token] = [
        'phone' => $SoDienThoai,
        'expires' => $expires,
        'created' => date('Y-m-d H:i:s')
    ];
    
    // Xóa token cũ (chỉ giữ 10 token gần nhất)
    if (count($_SESSION['reset_tokens']) > 10) {
        $keys = array_keys($_SESSION['reset_tokens']);
        unset($_SESSION['reset_tokens'][$keys[0]]);
    }
    
    return $token;
}

function user_verifyResetToken($token){
    if (!isset($_SESSION['reset_tokens'][$token])) {
        return false;
    }
    
    $tokenData = $_SESSION['reset_tokens'][$token];
    
    // Kiểm tra token có hết hạn không
    if (strtotime($tokenData['expires']) < time()) {
        unset($_SESSION['reset_tokens'][$token]);
        return false;
    }
    
    return $tokenData;
}

function user_updatePassword($SoDienThoai, $newPassword){
    $sql = "UPDATE TaiKhoan SET MatKhau=? WHERE SoDienThoai=?";
    return pdo_execute($sql, md5($newPassword), $SoDienThoai);
}

function user_deleteResetToken($token){
    if (isset($_SESSION['reset_tokens'][$token])) {
        unset($_SESSION['reset_tokens'][$token]);
    }
}

// Hàm giả lập gửi SMS (trong thực tế cần tích hợp API SMS)
function user_sendResetSMS($SoDienThoai, $token){
    // Trong thực tế, bạn sẽ gửi SMS qua API như Twilio, Nexmo, v.v.
    // Ở đây chỉ giả lập
    
    $resetLink = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . "?mod=user&act=reset-password&token=" . $token;
    $message = "Mã đặt lại mật khẩu của bạn: " . substr($token, 0, 8) . ". Link: " . $resetLink;
    
    // Log SMS để test (trong thực tế bỏ dòng này)
    error_log("SMS to {$SoDienThoai}: {$message}");
    
    // Giả lập thành công 95%
    return rand(1, 100) <= 95;
}