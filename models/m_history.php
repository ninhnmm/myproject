<?php

include_once 'models/pdo.php';

function history_add($MaTK, $NgayMuon, $NgayTra, $SoNgayMuon, $TongTien, $TrangThai){
    $sql = "INSERT INTO lichsu(`MaTK` , `NgayMuon` , `NgayTra` , `SoSachMuon` , `TongTien` , `TrangThai`)
     VALUES(?,?,?,?,?,?)";
     return pdo_insert($sql, $MaTK, $NgayMuon, $NgayTra, $SoNgayMuon, $TongTien, $TrangThai);
}

function history_addDetail($MaLS, $MaSach, $SoLuong){
    $sql = "INSERT INTO chitietlichsu(`MaLS`, `MaSach`, `SoLuong`) 
    VALUES(?,?,?)";
    pdo_execute($sql, $MaLS, $MaSach, $SoLuong);
}

function history_getAll() {
    $sql = "SELECT ls.*, tk.HoTen 
            FROM lichsu ls 
            INNER JOIN taikhoan tk ON ls.MaTK = tk.MaTK ORDER BY ls.NgayMuon DESC";
    return pdo_getAll($sql);
}

function history_getById($MaLS) {
    $sql = "SELECT ls.*, tk.HoTen 
            FROM lichsu ls 
            INNER JOIN taikhoan tk ON ls.MaTK = tk.MaTK WHERE ls.MaLS = ?";
    return pdo_getOne($sql, $MaLS);
}


function history_getDetailById($MaLS) {
    $sql = "SELECT ct.*, s.TuaSach, s.HinhAnh FROM chitietlichsu ct INNER JOIN sach s ON ct.MaSach = s.MaSach WHERE ct.MaLS = ?";
    return pdo_getAll($sql, $MaLS);
}

function history_updateStatus($MaLS, $TrangThai) {
    $sql = "UPDATE lichsu SET TrangThai = ? WHERE MaLS = ?";
    pdo_execute($sql, $TrangThai, $MaLS);
}

function history_count()
{
    $sql = "SELECT COUNT(*) FROM lichsu WHERE TrangThai=? OR TrangThai=?";
    return pdo_getValue($sql, 'dang-muon', 'da-tra');
}

function history_income() {
    $sql = "SELECT 
                YEAR(NgayMuon) AS Nam, 
                MONTH(NgayMuon) AS Thang, 
                SUM(TongTien) AS DoanhThu 
            FROM 
                lichsu 
            GROUP BY 
                YEAR(NgayMuon), MONTH(NgayMuon) 
            ORDER BY 
                YEAR(NgayMuon) ASC, MONTH(NgayMuon) ASC;";
    
    return pdo_getAll($sql);
}


class M_history {
    public function insertOrder($user_id, $cart, $total) {
        $db = new PDO_Connect();
        $conn = $db->connect();

        // Lưu đơn hàng
        $sql = "INSERT INTO orders (user_id, total, created_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $total]);
        $order_id = $conn->lastInsertId();

        // Lưu chi tiết đơn hàng
        $sql_detail = "INSERT INTO order_details (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);

        foreach ($cart as $item) {
            $stmt_detail->execute([
                $order_id,
                $item['id'],
                $item['quantity'],
                $item['price']
            ]);
        }

        return $order_id;
    }
}
?>