<?php
session_start(); // nếu chưa có

if (isset($_GET['act'])) {
    switch ($_GET['act']) {
        case 'post-comment':
            if (isset($_SESSION['user']) && isset($_POST['MaSach'], $_POST['NoiDung'])) {
                $MaSach = (int) $_POST['MaSach']; // ép kiểu an toàn
                $NoiDung = trim($_POST['NoiDung']);
                $MaTK = $_SESSION['user']['MaTK'];

                if ($NoiDung !== '') {
                    include_once "./models/m_comment.php";
                    comment_add($MaTK, $MaSach, $NoiDung);
                }
                header("Location: ?mod=book&act=detail&id=$MaSach");
                exit;
            } else {
                // nếu chưa đăng nhập thì chuyển về login
                header("Location: ?mod=user&act=login");
                exit;
            }
            break;
    }
} else {
    header("Location: ?mod=page&act=home");
    exit;
}
