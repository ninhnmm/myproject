<?php

if (($_GET['act'])) {
    switch ($_GET['act']) {
    case 'dashboard':
        include_once "models/m_book.php";
        $soSach = book_count();
        include_once "models/m_subject.php";
        $soChuDe = subject_count();
        include_once "models/m_user.php";
        $soBanDoc = user_count();
        include_once "models/m_history.php";
        $soLuotMuon = history_count();
        $ThongKeDoanhThu = history_income();
        $ThongKeSach = subject_countBook();

        include_once "views/v_admin_header.php";
        include_once "views/v_admin_page_dashboard.php";
        include_once "views/v_admin_footer.php";
        break;
}
}else {
    header("Location: ?mod=page&act=home");
}