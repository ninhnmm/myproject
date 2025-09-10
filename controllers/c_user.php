<?php

if (isset($_GET['act'])) {
    switch ($_GET['act']) {
  case 'post-register':
            // Lấy dữ liệu từ form
            $HoTen = trim($_POST['HoTen'] ?? '');
            $SoDienThoai = trim($_POST['SoDienThoai'] ?? '');
            $MatKhau = $_POST['MatKhau'] ?? '';
            $MatKhau2 = $_POST['MatKhau2'] ?? '';
            
            // Lưu dữ liệu cũ để hiển thị lại khi có lỗi
            $_SESSION['old_data'] = [
                'HoTen' => $HoTen,
                'SoDienThoai' => $SoDienThoai
            ];
            
            $errors = [];
            
            // Validate cơ bản - chỉ kiểm tra không rỗng
            if (empty($HoTen)) {
                $errors[] = "Vui lòng nhập họ tên!";
            }
            
            if (empty($SoDienThoai)) {
                $errors[] = "Vui lòng nhập số điện thoại!";
            }
            
            if (empty($MatKhau)) {
                $errors[] = "Vui lòng nhập mật khẩu!";
            }
            
            // Validate xác nhận mật khẩu
            if (empty($MatKhau2)) {
                $errors[] = "Vui lòng xác nhận mật khẩu!";
            } elseif ($MatKhau !== $MatKhau2) {
                $errors[] = "Mật khẩu xác nhận không khớp!";
            }
            
            // Nếu có lỗi validation, quay về trang đăng ký
            if (!empty($errors)) {
                $_SESSION['alert'] = implode('<br>', $errors);
                header("Location: ?mod=user&act=register");
                exit;
            }
            
            // Kiểm tra số điện thoại đã tồn tại
            include_once "./models/m_user.php";
            
            if (user_hasPhone($SoDienThoai)) {
                $_SESSION['alert'] = "Số điện thoại đã được đăng ký! Vui lòng sử dụng số khác.";
                header("Location: ?mod=user&act=register");
                exit;
            }
            
            // Thực hiện đăng ký
            try {
                user_register($HoTen, $SoDienThoai, $MatKhau);
                
                // Xóa dữ liệu cũ
                unset($_SESSION['old_data']);
                
                // Thông báo thành công
                $_SESSION['success'] = "Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.";
                header("Location: ?mod=user&act=login");
                
            } catch (Exception $e) {
                $_SESSION['alert'] = "Có lỗi xảy ra trong quá trình đăng ký! Vui lòng thử lại.";
                header("Location: ?mod=user&act=register");
            }
            break;
            
        // ========== QUÊN MẬT KHẨU ==========
        case 'forgot-password':
            include_once "views/v_header.php";
            include_once "views/v_user_forgot.php";
            include_once "views/v_footer.php";
            break;
            
        case 'post-forgot':
            $SoDienThoai = trim($_POST['SoDienThoai'] ?? '');
            
            // Lưu dữ liệu cũ
            $_SESSION['old_data'] = ['SoDienThoai' => $SoDienThoai];
            
            if (empty($SoDienThoai)) {
                $_SESSION['alert'] = "Vui lòng nhập số điện thoại!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            include_once "./models/m_user.php";
            
            // Kiểm tra số điện thoại có tồn tại không
            if (!user_hasPhone($SoDienThoai)) {
                $_SESSION['alert'] = "Số điện thoại chưa được đăng ký!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            try {
                // Tạo token reset
                $token = user_createResetToken($SoDienThoai);
                
                // Gửi SMS (giả lập)
                $smsSent = user_sendResetSMS($SoDienThoai, $token);
                
                if ($smsSent) {
                    unset($_SESSION['old_data']);
                    $_SESSION['success'] = "Mã xác nhận đã được gửi đến số điện thoại của bạn. Vui lòng kiểm tra tin nhắn.";
                    header("Location: ?mod=user&act=forgot-password");
                } else {
                    $_SESSION['alert'] = "Có lỗi khi gửi tin nhắn! Vui lòng thử lại sau.";
                    header("Location: ?mod=user&act=forgot-password");
                }
                
            } catch (Exception $e) {
                $_SESSION['alert'] = "Có lỗi xảy ra! Vui lòng thử lại.";
                header("Location: ?mod=user&act=forgot-password");
            }
            break;
            
        case 'reset-password':
            $token = $_GET['token'] ?? '';
            
            if (empty($token)) {
                $_SESSION['alert'] = "Link không hợp lệ!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            include_once "./models/m_user.php";
            
            // Verify token
            $tokenData = user_verifyResetToken($token);
            
            if (!$tokenData) {
                $_SESSION['alert'] = "Link đã hết hạn hoặc không hợp lệ!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            include_once "views/v_header.php";
            include_once "views/v_user_reset.php";
            include_once "views/v_footer.php";
            break;
            
        case 'post-reset':
            $token = $_POST['token'] ?? '';
            $MatKhauMoi = $_POST['MatKhauMoi'] ?? '';
            $MatKhauMoi2 = $_POST['MatKhauMoi2'] ?? '';
            
            if (empty($token)) {
                $_SESSION['alert'] = "Token không hợp lệ!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            include_once "./models/m_user.php";
            
            // Verify token
            $tokenData = user_verifyResetToken($token);
            
            if (!$tokenData) {
                $_SESSION['alert'] = "Token đã hết hạn hoặc không hợp lệ!";
                header("Location: ?mod=user&act=forgot-password");
                exit;
            }
            
            $errors = [];
            
            if (empty($MatKhauMoi)) {
                $errors[] = "Vui lòng nhập mật khẩu mới!";
            }
            
            if (empty($MatKhauMoi2)) {
                $errors[] = "Vui lòng xác nhận mật khẩu mới!";
            } elseif ($MatKhauMoi !== $MatKhauMoi2) {
                $errors[] = "Mật khẩu xác nhận không khớp!";
            }
            
            if (!empty($errors)) {
                $_SESSION['alert'] = implode('<br>', $errors);
                header("Location: ?mod=user&act=reset-password&token=" . $token);
                exit;
            }
            
            try {
                // Cập nhật mật khẩu
                user_updatePassword($tokenData['phone'], $MatKhauMoi);
                
                // Xóa token đã sử dụng
                user_deleteResetToken($token);
                
                $_SESSION['success'] = "Đổi mật khẩu thành công! Bạn có thể đăng nhập với mật khẩu mới.";
                header("Location: ?mod=user&act=login");
                
            } catch (Exception $e) {
                $_SESSION['alert'] = "Có lỗi xảy ra khi đổi mật khẩu! Vui lòng thử lại.";
                header("Location: ?mod=user&act=reset-password&token=" . $token);
            }
            break;

            
           


case 'wallet':
    if (!isset($_SESSION['user'])) {
        header("Location: ?mod=user&act=login");
        exit;
    }
    
    include_once "models/m_wallet.php";
    $soDu = wallet_getBalance($_SESSION['user']['MaTK']);
    
    // Tạm thời không lấy lịch sử vì chưa có bảng
    // $lichSuGiaoDich = wallet_getTransactionHistory($_SESSION['user']['MaTK']);
    
    include_once "views/v_header.php";
    include_once "views/v_user_wallet.php";
    include_once "views/v_footer.php";
    break;

case 'addMoney':
    if (!isset($_SESSION['user'])) {
        header("Location: ?mod=user&act=login");
        exit;
    }
    
    $amount = isset($_GET['amount']) ? floatval($_GET['amount']) : 0;
    $method = isset($_GET['method']) ? $_GET['method'] : 'MoMo';
    
    // Validate số tiền
    if ($amount < 10000) {
        $_SESSION['alert'] = "Số tiền nạp tối thiểu là 10,000đ!";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    if ($amount > 50000000) {
        $_SESSION['alert'] = "Số tiền nạp tối đa là 50,000,000đ!";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    // Tính toán bonus
    
    
    // Tạo mã giao dịch unique
    $transactionId = 'NAP' . date('YmdHis') . sprintf('%03d', rand(100, 999));
    
    // Lưu vào session (vì chưa có bảng database)
    $_SESSION['pending_transaction'] = [
        'transaction_id' => $transactionId,
        'amount' => $amount,
        'bonus' => $bonus,
        'total' => $totalAmount,
        'method' => $method,
        'user_id' => $_SESSION['user']['MaTK'],
        'created_at' => time(),
        'expires_at' => strtotime('+15 minutes')
    ];
    
    // Chuyển đến trang thanh toán tương ứng
    switch ($method) {
        case 'MoMo':
            header("Location: ?mod=user&act=paymentMomo");
            break;
        case 'ZaloPay':
            header("Location: ?mod=user&act=paymentZaloPay");
            break;
        case 'Banking':
            header("Location: ?mod=user&act=paymentBanking");
            break;
        case 'ATM':
            header("Location: ?mod=user&act=paymentATM");
            break;
        case 'CreditCard':
            header("Location: ?mod=user&act=paymentCredit");
            break;
        default:
            header("Location: ?mod=user&act=paymentMomo");
    }
    exit;
    break;

case 'paymentMomo':
case 'paymentZaloPay':
case 'paymentBanking':
case 'paymentATM':
case 'paymentCredit':
    if (!isset($_SESSION['pending_transaction'])) {
        $_SESSION['alert'] = "Không tìm thấy giao dịch!";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    $transaction = $_SESSION['pending_transaction'];
    
    // Kiểm tra giao dịch có hết hạn không
    if (time() > $transaction['expires_at']) {
        unset($_SESSION['pending_transaction']);
        $_SESSION['alert'] = "Giao dịch đã hết hạn! Vui lòng thực hiện lại.";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    include_once "views/v_header.php";
    
    switch ($_GET['act']) {
        case 'paymentMomo':
            include_once "views/v_payment_momo.php";
            break;
        case 'paymentZaloPay':
            include_once "views/v_payment_zalopay.php";
            break;
        case 'paymentBanking':
            include_once "views/v_payment_banking.php";
            break;
        case 'paymentATM':
            include_once "views/v_payment_atm.php";
            break;
        case 'paymentCredit':
            include_once "views/v_payment_credit.php";
            break;
    }
    
    include_once "views/v_footer.php";
    break;

case 'confirmPayment':
    if (!isset($_SESSION['pending_transaction'])) {
        $_SESSION['alert'] = "Không tìm thấy giao dịch!";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    $transaction = $_SESSION['pending_transaction'];
    
    // Kiểm tra giao dịch có hết hạn không
    if (time() > $transaction['expires_at']) {
        unset($_SESSION['pending_transaction']);
        $_SESSION['alert'] = "Giao dịch đã hết hạn!";
        header("Location: ?mod=user&act=wallet");
        exit;
    }
    
    include_once "./models/m_wallet.php";
    
    // Giả lập xác thực thanh toán (95% thành công)
    $paymentVerified = wallet_verifyPayment($transaction['transaction_id'], $transaction['method']);
    
    if ($paymentVerified) {
        try {
            // Cộng tiền vào tài khoản
            wallet_addMoney($transaction['user_id'], $transaction['total']);
            
            $message = "Nạp tiền thành công!<br>";
            $message .= "• Số tiền nạp: " . number_format($transaction['amount']) . "đ<br>";
            
            if ($transaction['bonus'] > 0) {
                $message .= "• Bonus: " . number_format($transaction['bonus']) . "đ<br>";
            }
            
            $message .= "• Tổng cộng: " . number_format($transaction['total']) . "đ<br>";
            $message .= "• Phương thức: " . $transaction['method'] . "<br>";
            $message .= "• Mã giao dịch: " . $transaction['transaction_id'];
            
            $_SESSION['alert'] = $message;
            unset($_SESSION['pending_transaction']);
            
            header("Location: ?mod=user&act=wallet");
            
        } catch (Exception $e) {
            $_SESSION['alert'] = "Có lỗi xảy ra trong quá trình xử lý! Vui lòng liên hệ support.";
            header("Location: ?mod=user&act=wallet");
        }
        
    } else {
        $_SESSION['alert'] = "Thanh toán thất bại! Vui lòng thử lại.";
        unset($_SESSION['pending_transaction']);
        header("Location: ?mod=user&act=wallet");
    }
    exit;
    break;

case 'cancelPayment':
    if (isset($_SESSION['pending_transaction'])) {
        unset($_SESSION['pending_transaction']);
        $_SESSION['alert'] = "Giao dịch đã được hủy.";
    }
    header("Location: ?mod=user&act=wallet");
    exit;
    break;


    }
} else {
    header("Location: ?mod=page&act=home");
}
