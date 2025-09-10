<?php

if (($_GET['act'])) {
    switch ($_GET['act']) {
    case 'home':
        include_once "models/m_book.php";
        $bookListHightLight = book_getHighlight();
        $bookListNew = book_getNew();
        include_once "views/v_header.php";
        include_once "views/v_page_home.php";
        include_once "views/v_footer.php";
        break;
    default:
        break;
}
}else {
    header("Location: ?mod=page&act=home");
}