<?php

include_once 'models/pdo.php';

function subject_getAll(){
    $sql = "SELECT * FROM chude";
    return pdo_getAll($sql);
}

function subject_count()
{
    $sql = "SELECT COUNT(*) FROM chude";
    return pdo_getValue($sql);
}

function subject_countBook() {
    $sql = "SELECT s.MaCD, cd.TenChuDe, COUNT(*) AS SoLuongSach
            FROM sach s
            INNER JOIN chude cd ON s.MaCD = cd.MaCD
            GROUP BY s.MaCD, cd.TenChuDe";
    return pdo_getAll($sql);
}
