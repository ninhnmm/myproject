<?php

if (isset($_GET['act'])) {
    switch ($_GET['act']) {
    case 'order':
        include_once "models/m_history.php";
        $historyList = history_getAll();
        include_once "views/v_admin_header.php";
        include_once "views/v_admin_book_order.php";
        include_once "views/v_admin_footer.php";
        break;
    
    case 'orderDetail':
        include_once "models/m_history.php";
        $MaLS = $_GET['id'];
        $history = history_getById($MaLS);
        $historyDetail = history_getDetailById($MaLS);
        include_once "views/v_admin_header.php";
        include_once "views/v_admin_book_orderDetail.php";
        include_once "views/v_admin_footer.php";
        break;
    
    case 'updateOrderStatus':
        $TrangThai = $_GET['status'];
        $MaLS = $_GET['id'];
        include_once "models/m_history.php";
        history_updateStatus($MaLS, $TrangThai);
        header("Location: admin.php?mod=book&act=orderDetail&id=$MaLS");
        break;
    case 'list':
        include_once "models/m_book.php";
        $bookList = book_getAll();
        include_once "views/v_admin_header.php";
        include_once "views/v_admin_book_list.php";
        include_once "views/v_admin_footer.php";
        break;
    case 'add':
        include_once "models/m_subject.php";
        $subjectList = subject_getAll();
        include_once "views/v_admin_header.php";
        include_once "views/v_admin_book_add.php";
        include_once "views/v_admin_footer.php";
        break;
  case 'postAdd':
    $TuaSach = trim($_POST['TuaSach']);
    $TacGia = trim($_POST['TacGia']);
    $GiaTri = (int)$_POST['GiaTri'];
    $MoTa = trim($_POST['MoTa']);
    $ChuDe = (int)$_POST['ChuDe'];
    $SoLuong = (int)$_POST['SoLuong'];
    $GhimTrangChu = isset($_POST['GhimTrangChu']) ? $_POST['GhimTrangChu'] : 0;

    // Thay thế đoạn code upload (dòng 36):
if (isset($_FILES['HinhAnh']) && $_FILES['HinhAnh']['error'] == 0) {
    // Kiểm tra định dạng file
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['HinhAnh']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        $fileName = rand(100000, 9999999) . '.' . $ext;
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], "upload/product/$fileName");
    } else {
        $_SESSION['alert'] = "Chỉ cho phép upload file ảnh!";
        header("Location: admin.php?mod=book&act=add");
        exit;
    }
}

    $HinhAnh = isset($fileName) ? $fileName : "";

    include_once "models/m_book.php";
    book_add($TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, $ChuDe, $SoLuong, $GhimTrangChu);
    
    $_SESSION['alert'] = "Đã thêm thành công";
    header("Location: admin.php?mod=book&act=list");
    break;

     case 'update':
        include_once "models/m_book.php";
        $MaSach = $_GET['id'];
        $book = book_getById($MaSach);
        include_once "models/m_subject.php";
        $subjectList = subject_getAll();
        include_once "views/v_admin_header.php";
        include_once "views/v_admin_book_update.php";
        include_once "views/v_admin_footer.php";
        break;

    case 'postUpdate':
        $MaSach = $_POST['MaSach'];
        $TuaSach = trim($_POST['TuaSach']);
        $TacGia = trim($_POST['TacGia']);
        $GiaTri = (int)$_POST['GiaTri'];
        $MoTa = trim($_POST['MoTa']);
        $ChuDe = (int)$_POST['ChuDe'];
        $SoLuong = (int)$_POST['SoLuong'];
        $GhimTrangChu = isset($_POST['GhimTrangChu']) ? $_POST['GhimTrangChu'] : 0;

        if (isset($_FILES['HinhAnh']) && $_FILES['HinhAnh']['error'] == 0) {
        $fileName = rand(100000, 9999999) . $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], "upload/product/$fileName");
    } else {
        $fileName = $_POST['HinhAnhHienTai'];
    }

    $HinhAnh = isset($fileName) ? $fileName : "";
    include_once "models/m_book.php";
        book_update($MaSach, $TuaSach, $HinhAnh, $TacGia, $GiaTri, $MoTa, 
        $ChuDe, $SoLuong, $GhimTrangChu);
        $_SESSION['alert'] = "Cập nhật thành công";
        header("Location: admin.php?mod=book&act=update&id= ".$MaSach);
        break;

    case 'delete':
        include_once "models/m_book.php";
        book_delete($_GET['id']);
        $_SESSION['alert'] = "Đã xóa thành công";
        header("Location: admin.php?mod=book&act=list ");
        break;
}
}else {
    header("Location: ?mod=page&act=home");
}