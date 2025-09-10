<?php
// controllers/c_payment.php
include_once 'models/m_book.php';
include_once 'models/m_payment.php';

$act = $_GET['act'] ?? 'checkout';

switch ($act) {
    case 'checkout':
        // Hiển thị trang thanh toán
        if (!isset($_SESSION['user'])) {
            header("Location: ?mod=user&act=login");
            exit;
        }
        
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header("Location: ?mod=book&act=cart");
            exit;
        }
        
        $cart = $_SESSION['cart'];
        $total = $_SESSION['TongTien'] ?? 0;
        $user = $_SESSION['user'];
        
        include_once 'views/v_header.php';
        include_once 'views/v_payment_checkout.php';
        include_once 'views/v_footer.php';
        break;
        
    case 'process':
        // Xử lý thanh toán
        if (!isset($_SESSION['user']) || !isset($_SESSION['cart'])) {
            header("Location: ?mod=page&act=home");
            exit;
        }
        
        $paymentMethod = $_POST['payment_method'] ?? '';
        $bankCode = $_POST['bank_code'] ?? '';
        
        if ($paymentMethod === 'vnpay') {
            // Chuyển hướng đến VNPay
            redirectToVNPay();
        } elseif ($paymentMethod === 'momo') {
            // Chuyển hướng đến MoMo
            redirectToMoMo();
        } elseif ($paymentMethod === 'bank_transfer') {
            // Thanh toán chuyển khoản
            processBankTransfer($bankCode);
        } else {
            $_SESSION['alert'] = 'Vui lòng chọn phương thức thanh toán!';
            header("Location: ?mod=payment&act=checkout");
        }
        break;
        
    case 'vnpay_return':
        // Xử lý kết quả trả về từ VNPay
        $vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? '';
        $vnp_TxnRef = $_GET['vnp_TxnRef'] ?? '';
        $vnp_Amount = $_GET['vnp_Amount'] ?? 0;
        
        if ($vnp_ResponseCode == '00') {
            // Thanh toán thành công
            completeOrder($vnp_TxnRef, 'vnpay', $vnp_Amount / 100);
        } else {
            // Thanh toán thất bại
            $_SESSION['alert'] = 'Thanh toán thất bại!';
            header("Location: ?mod=payment&act=checkout");
        }
        break;
        
    case 'momo_return':
        // Xử lý kết quả trả về từ MoMo
        $resultCode = $_GET['resultCode'] ?? '';
        $orderId = $_GET['orderId'] ?? '';
        $amount = $_GET['amount'] ?? 0;
        
        if ($resultCode == '0') {
            // Thanh toán thành công
            completeOrder($orderId, 'momo', $amount);
        } else {
            // Thanh toán thất bại
            $_SESSION['alert'] = 'Thanh toán thất bại!';
            header("Location: ?mod=payment&act=checkout");
        }
        break;
        
    case 'success':
        // Trang thanh toán thành công
        include_once 'views/v_header.php';
        include_once 'views/v_payment_success.php';
        include_once 'views/v_footer.php';
        break;
}

function redirectToVNPay() {
    $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
    $vnp_Returnurl = "http://localhost:8081/myproject/?mod=payment&act=vnpay_return";
    $vnp_TmnCode = "YOUR_TMN_CODE"; // Mã website tại VNPAY 
    $vnp_HashSecret = "YOUR_HASH_SECRET"; // Chuỗi bí mật
    
    $vnp_TxnRef = time(); // Mã đơn hàng
    $vnp_OrderInfo = "Thanh toán mượn sách - " . $_SESSION['user']['HoTen'];
    $vnp_OrderType = "billpayment";
    $vnp_Amount = $_SESSION['TongTien'] * 100;
    $vnp_Locale = "vn";
    $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
    
    $inputData = array(
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $vnp_OrderInfo,
        "vnp_OrderType" => $vnp_OrderType,
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef,
    );
    
    ksort($inputData);
    $query = "";
    $hashdata = "";
    
    foreach ($inputData as $key => $value) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
        $query .= urlencode($key) . "=" . urlencode($value) . '&';
    }
    
    $vnp_Url = $vnp_Url . "?" . $query;
    $hashdata = ltrim($hashdata, '&');
    
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
    
    // Lưu thông tin đơn hàng tạm thời
    $_SESSION['temp_order'] = array(
        'txn_ref' => $vnp_TxnRef,
        'amount' => $_SESSION['TongTien'],
        'cart' => $_SESSION['cart'],
        'user_id' => $_SESSION['user']['MaND']
    );
    
    header('Location: ' . $vnp_Url);
    exit();
}

function redirectToMoMo() {
    $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
    
    $partnerCode = 'MOMOBKUN20180529';
    $accessKey = 'klm05TvNBzhg7h7j';
    $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
    $orderInfo = "Thanh toán mượn sách - " . $_SESSION['user']['HoTen'];
    $amount = $_SESSION['TongTien'];
    $orderId = time() . "";
    $redirectUrl = "http://localhost:8081/myproject/?mod=payment&act=momo_return";
    $ipnUrl = "http://localhost:8081/myproject/?mod=payment&act=momo_return";
    $extraData = "";
    
    $requestId = time() . "";
    $requestType = "payWithATM";
    
    // Tạo chữ ký
    $rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
    $signature = hash_hmac("sha256", $rawHash, $secretKey);
    
    $data = array(
        'partnerCode' => $partnerCode,
        'partnerName' => "HCMC Lib",
        'storeId' => "MomoTestStore",
        'requestId' => $requestId,
        'amount' => $amount,
        'orderId' => $orderId,
        'orderInfo' => $orderInfo,
        'redirectUrl' => $redirectUrl,
        'ipnUrl' => $ipnUrl,
        'lang' => 'vi',
        'extraData' => $extraData,
        'requestType' => $requestType,
        'signature' => $signature
    );
    
    $result = execPostRequest($endpoint, json_encode($data));
    $jsonResult = json_decode($result, true);
    
    // Lưu thông tin đơn hàng tạm thời
    $_SESSION['temp_order'] = array(
        'order_id' => $orderId,
        'amount' => $amount,
        'cart' => $_SESSION['cart'],
        'user_id' => $_SESSION['user']['MaND']
    );
    
    header('Location: ' . $jsonResult['payUrl']);
    exit();
}

function execPostRequest($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data))
    );
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

function processBankTransfer($bankCode) {
    // Xử lý chuyển khoản ngân hàng
    $orderId = time();
    
    // Tạo thông tin chuyển khoản
    $transferInfo = array(
        'order_id' => $orderId,
        'amount' => $_SESSION['TongTien'],
        'bank_code' => $bankCode,
        'content' => "HCMCLIB " . $orderId,
        'account_number' => getBankAccountNumber($bankCode)
    );
    
    $_SESSION['transfer_info'] = $transferInfo;
    $_SESSION['temp_order'] = array(
        'order_id' => $orderId,
        'amount' => $_SESSION['TongTien'],
        'cart' => $_SESSION['cart'],
        'user_id' => $_SESSION['user']['MaND']
    );
    
    header("Location: ?mod=payment&act=bank_transfer_info");
}

function getBankAccountNumber($bankCode) {
    $bankAccounts = array(
        'vcb' => '1234567890',
        'tcb' => '0987654321',
        'acb' => '5555666677',
        'mb' => '1111222233'
    );
    
    return $bankAccounts[$bankCode] ?? '0000000000';
}

function completeOrder($orderId, $paymentMethod, $amount) {
    if (!isset($_SESSION['temp_order'])) {
        header("Location: ?mod=page&act=home");
        exit;
    }
    
    $tempOrder = $_SESSION['temp_order'];
    
    // Tạo đơn hàng trong database
    $m_payment = new M_Payment();
    $orderData = array(
        'MaND' => $tempOrder['user_id'],
        'NgayMuon' => date('Y-m-d H:i:s'),
        'NgayTra' => $_SESSION['NgayTra'] ?? date('Y-m-d', strtotime('+7 days')),
        'SoSachMuon' => $_SESSION['SoSachMuon'],
        'TongTien' => $amount,
        'TrangThai' => 'da_thanh_toan',
        'PhuongThucThanhToan' => $paymentMethod
    );
    
    $orderId = $m_payment->createOrder($orderData, $tempOrder['cart']);
    
    if ($orderId) {
        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        unset($_SESSION['TongTien']);
        unset($_SESSION['SoSachMuon']);
        unset($_SESSION['temp_order']);
        
        $_SESSION['alert'] = 'Thanh toán thành công! Đơn hàng của bạn đang được xử lý.';
        header("Location: ?mod=payment&act=success");
    } else {
        $_SESSION['alert'] = 'Có lỗi xảy ra khi tạo đơn hàng!';
        header("Location: ?mod=payment&act=checkout");
    }
}
?>