<?php

include_once 'models/pdo.php';

function comment_add($MaTK, $MaSach, $NoiDung){
    $sql = "INSERT INTO camnghi(`MaTK`, `MaSach`, `NoiDung`) VALUES(?,?,?)";
    pdo_execute($sql, $MaTK, $MaSach, $NoiDung);
}

function comment_getByBook($MaSach){
    $sql = "SELECT c.*, t.HoTen
            FROM camnghi c
            JOIN taikhoan t ON c.MaTK = t.MaTK
            WHERE c.MaSach = ?
            ORDER BY c.NgayGui DESC";
    return pdo_getAll($sql, $MaSach);
}
