<?php
include_once 'models/pdo.php';

// Các function cơ bản đã có
function wallet_getBalance($MaTK) {
    $sql = "SELECT SoDu FROM taikhoan WHERE MaTK = ?";
    $result = pdo_getValue($sql, $MaTK);
    return $result ?: 0;
}

function wallet_updateBalance($MaTK, $SoDu) {
    $sql = "UPDATE taikhoan SET SoDu = ? WHERE MaTK = ?";
    pdo_execute($sql, $SoDu, $MaTK);
}

function wallet_addMoney($MaTK, $SoTien) {
    $currentBalance = wallet_getBalance($MaTK);
    $newBalance = $currentBalance + $SoTien;
    wallet_updateBalance($MaTK, $newBalance);
}

function wallet_deductMoney($MaTK, $SoTien) {
    $currentBalance = wallet_getBalance($MaTK);
    if ($currentBalance >= $SoTien) {
        $newBalance = $currentBalance - $SoTien;
        wallet_updateBalance($MaTK, $newBalance);
        return true;
    }
    return false;
}

// === CÁC FUNCTION MỚI - ĐÃ SỬA LỖI ===

/**
 * Kiểm tra có phải lần đầu nạp tiền không
 */
function wallet_isFirstDeposit($MaTK) {
    // Tạm thời check bằng cách kiểm tra SoDu = 0
    // Khi có bảng wallet_transactions thì sẽ check chính xác hơn
    $currentBalance = wallet_getBalance($MaTK);
    return $currentBalance == 0;
}

/**
 * Tạo giao dịch mới - Tạm thời lưu vào session
 */
function wallet_createTransaction($data) {
    // Vì chưa có bảng wallet_transactions, tạm thời return ID giả
    return time() . rand(100, 999);
}

/**
 * Cập nhật trạng thái giao dịch - Tạm thời không làm gì
 */
function wallet_updateTransactionStatus($transactionId, $status) {
    // Tạm thời không làm gì vì chưa có bảng
    return true;
}

/**
 * Lấy lịch sử giao dịch của user - SỬA LỖI LIMIT
 */
function wallet_getTransactionHistory($MaTK, $limit = 20) {
    // Vì chưa có bảng wallet_transactions, tạm thời return mảng rỗng
    // Khi có bảng thì dùng query này (không bind LIMIT):
    
    // Cách 1: Dùng string concatenation (cẩn thận với SQL injection)
    $limit = (int)$limit; // Cast để đảm bảo an toàn
    $sql = "SELECT 
                'NAP' as transaction_id,
                'deposit' as transaction_type,
                0 as amount,
                0 as bonus,
                0 as total_amount,
                'demo' as payment_method,
                'completed' as status,
                NOW() as created_at
            FROM taikhoan 
            WHERE MaTK = ? 
            LIMIT " . $limit;
    
    // Hoặc cách 2: Lấy tất cả rồi limit bằng PHP
    // return array_slice(pdo_getAll($sql, $MaTK), 0, $limit);
    
    // Tạm thời return mảng demo
    return [];
}

/**
 * Lấy trạng thái giao dịch - Tạm thời
 */
function wallet_getTransactionStatus($transactionId, $MaTK) {
    return [
        'status' => 'completed',
        'updated_at' => date('Y-m-d H:i:s')
    ];
}

/**
 * Xác thực thanh toán (giả lập)
 */
function wallet_verifyPayment($transactionId, $method) {
    // Giả lập thành công 95% trường hợp cho demo
    return rand(1, 100) <= 95;
}

/**
 * Thêm chi tiết giao dịch - Tạm thời
 */
function wallet_addTransactionDetail($transactionId, $details) {
    // Tạm thời không làm gì
    return true;
}

/**
 * Lấy thống kê giao dịch - Tạm thời
 */
function wallet_getTransactionStats($MaTK) {
    return [
        'total_transactions' => 0,
        'total_deposited' => 0,
        'total_bonus' => 0,
        'successful_transactions' => 0,
        'failed_transactions' => 0
    ];
}

/**
 * Làm sạch giao dịch hết hạn - Tạm thời
 */
function wallet_cleanExpiredTransactions() {
    return true;
}

/**
 * Lấy giao dịch theo ID - Tạm thời
 */
function wallet_getTransactionById($id, $MaTK) {
    return null;
}

/**
 * Kiểm tra duplicate transaction - Tạm thời
 */
function wallet_checkDuplicateTransaction($transactionId) {
    return false;
}

/**
 * Function helper để tạo SQL với LIMIT an toàn
 */
function wallet_buildLimitQuery($baseSQL, $limit) {
    $limit = (int)$limit; // Cast để đảm bảo an toàn
    if ($limit > 0) {
        return $baseSQL . " LIMIT " . $limit;
    }
    return $baseSQL;
}
?>