<?php
$baseUrl = 'http://localhost:8081/myproject/';
session_start();

if (isset($_GET['mod'])) {
    switch ($_GET['mod']) {
        case 'page':
            include_once 'controllers/c_page.php';
            break;
        case 'user':
            include_once 'controllers/c_user.php';
            break;
        case 'book':
            include_once 'controllers/c_book.php';
            break;
        case 'comment':
            include_once 'controllers/c_comment.php';
        break;
        case 'search':
    include_once 'controllers/c_search.php';
    break;
        default:
            include_once 'controllers/c_page.php';
            break;
    }
} else {
    header("Location: ?mod=page&act=home");
    exit;
}
