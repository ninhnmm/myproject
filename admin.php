<?php
$baseUrl = 'http://localhost:8081/myproject/';
session_start();
//kiểm tra đăng nhập và quyền admin
if ( !isset($_SESSION['user']) || $_SESSION['user']['Quyen']==0){
    header("Location: index.php?mod=page&act=home");
}


if (isset($_GET['mod'])) {
    switch ($_GET['mod']) {
        case 'page':
            include_once 'controllers/c_admin_page.php';
            break;
        case 'user':
            include_once 'controllers/c_admin_user.php';
            break;
        case 'book':
            include_once 'controllers/c_admin_book.php';
            break;
        case 'comment':
            include_once 'controllers/c_admin_comment.php';
        break;
        default:
            include_once 'controllers/c_admin_page.php';
            break;
    }
} else {
    header("Location: ?mod=page&act=home");
    exit;
}
