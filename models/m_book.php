<?php

include_once 'models/pdo.php';

function book_getHighLight(){
    $sql = "SELECT * FROM sach ORDER BY LuotXem DESC LIMIT 8";
    return pdo_getAll($sql);
}

function book_getNew(){
    $sql = "SELECT * FROM sach ORDER BY MaSach DESC LIMIT 8";
    return pdo_getAll($sql);
}

function book_getById($id){
    $sql = "SELECT *  FROM sach s INNER JOIN chude cd ON s.MaCD = cd.MaCD WHERE MaSach = ?";
    return pdo_getOne($sql, $id);
}

function book_getRandomByCategory($id){
    $sql = "SELECT * FROM sach WHERE MaCD= ? ORDER BY RAND() LIMIT 4";
    return pdo_getAll($sql, $id);
}

function book_getAll(){
    $sql = "SELECT s.*, cd.TenChuDe FROM sach s INNER JOIN chude cd ON s.MaCD = cd.MaCD";
    return pdo_getAll($sql);
}

function book_add($TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, $ChuDe, $SoLuong, $GhimTrangChu){
    $sql = "INSERT INTO sach(`TuaSach`, `HinhAnh`, `TacGia`, `GiaTri`, `MoTa`, `MaCD`, `SoLuong`, `GhimTrangChu`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    pdo_execute($sql, $TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, $ChuDe, $SoLuong, $GhimTrangChu);
}

function book_update($MaSach, $TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, $ChuDe, $SoLuong, $GhimTrangChu){
    $sql = "UPDATE sach SET TuaSach=?, HinhAnh=?, TacGia=?, GiaTri=?, 
    MoTa=?, MaCD=?, SoLuong=?, GhimTrangChu=? WHERE MaSach=?";
    pdo_execute($sql, $TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, $ChuDe, $SoLuong, $GhimTrangChu, $MaSach);
}

function book_delete($MaSach)
{
    $sql = "DELETE FROM sach WHERE MaSach=?";
    pdo_execute($sql, $MaSach);
}

function book_count()
{
    $sql = "SELECT COUNT(*) FROM sach";
    return pdo_getValue($sql);
}



function book_search($keyword, $category = '', $sortBy = 'newest', $limit = 12, $offset = 0) {
    $sql = "SELECT s.*, cd.TenChuDe FROM sach s 
            INNER JOIN chude cd ON s.MaCD = cd.MaCD 
            WHERE 1=1";
    $params = [];
    
    if ($keyword) {
        $sql .= " AND (s.TuaSach LIKE ? OR s.TacGia LIKE ? OR s.MoTa LIKE ?)";
        $searchTerm = "%$keyword%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if ($category) {
        $sql .= " AND s.MaCD = ?";
        $params[] = $category;
    }
    
    // Sorting
    switch ($sortBy) {
        case 'price_asc':
            $sql .= " ORDER BY s.GiaTri ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY s.GiaTri DESC";
            break;
        case 'name_asc':
            $sql .= " ORDER BY s.TuaSach ASC";
            break;
        case 'name_desc':
            $sql .= " ORDER BY s.TuaSach DESC";
            break;
        default:
            $sql .= " ORDER BY s.MaSach DESC";
    }
    
    $sql .= " LIMIT $limit OFFSET $offset";
    
    return pdo_getAll($sql, ...$params);
}

function book_countSearch($keyword, $category = '') {
    $sql = "SELECT COUNT(*) FROM sach s WHERE 1=1";
    $params = [];
    
    if ($keyword) {
        $sql .= " AND (s.TuaSach LIKE ? OR s.TacGia LIKE ? OR s.MoTa LIKE ?)";
        $searchTerm = "%$keyword%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if ($category) {
        $sql .= " AND s.MaCD = ?";
        $params[] = $category;
    }
    
    return pdo_getValue($sql, ...$params);
}

function book_getRandomBooks($limit = 8) {
    $limit = (int)$limit; // Đảm bảo là số nguyên để tránh SQL injection
    $sql = "SELECT * FROM sach ORDER BY RAND() LIMIT $limit";
    return pdo_getAll($sql);
}