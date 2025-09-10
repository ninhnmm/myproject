<?php

if (isset($_GET['act'])) {
    switch ($_GET['act']) {
    case 'detail':
        include_once "./models/m_book.php";
        $bookDetail = book_getById($_GET['id']);
        $bookListRandom = book_getRandomByCategory($bookDetail['MaCD']);
        include_once "./models/m_comment.php";
        $commentList = comment_getByBook($_GET['id']);
        include_once "views/v_header.php";
        include_once "views/v_book_detail.php";
        include_once "views/v_footer.php";
        break;

    case 'cart':
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $cart = $_SESSION['cart'];
        $NgayMuon = date('Y-m-d');
        if (isset($_GET['returnDate'])) {
           $NgayTra = $_GET['returnDate'];
        } else {
            $NgayTra = date('Y-m-d' , strtotime($NgayMuon . ' + 7 days'));
        }
        
        $_SESSION['NgayTra'] = $NgayTra;
        $SoNgayMuon = date_diff(date_create($NgayTra), date_create($NgayMuon));
        $SoNgayMuon = $SoNgayMuon->days;

        include_once "./models/m_book.php";
        foreach ($cart as &$book) {
            $detail = book_getById($book['MaSach']);
            $book['TuaSach'] = $detail['TuaSach'];
            $book['HinhAnh'] = $detail['HinhAnh'];
            $book['GiaMuon'] = $detail['GiaTri'] * 0.001;
            $book['ThanhTien'] = $book['GiaMuon'] * $book['SoLuong'] * $SoNgayMuon;
        }

        include_once "views/v_header.php";
        include_once "views/v_book_cart.php";
        include_once "views/v_footer.php";
        break;

    case "addToCart":
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $MaSach = $_GET['id'];
        $inCart = false;
        foreach ($_SESSION['cart'] as &$book) {
            if ($book['MaSach'] == $MaSach) {
                $book['SoLuong']++;
                $inCart = true;
                break;
            }
        }

        if (!$inCart) {
            $_SESSION['cart'][] = [
                "MaSach" => $MaSach,
                "SoLuong" => 1
            ];
        }

        $_SESSION['alert'] = "Đã thêm vào giỏ";
        header("Location: ?mod=book&act=detail&id=$MaSach");
        exit;
        break;

    case "increase":
        $MaSach = $_GET['id'];
        foreach ($_SESSION['cart'] as &$book) {
            if ($book['MaSach'] == $MaSach) {
                $book['SoLuong']++;
                break;
            }
        }
        header("Location: ?mod=book&act=cart");
        exit;
        break;

    case "decrease":
        $MaSach = $_GET['id'];
        foreach ($_SESSION['cart'] as &$book) {
            if ($book['MaSach'] == $MaSach) {
                if ($book['SoLuong'] > 1) {
                    $book['SoLuong']--;
                }
                break;
            }
        }
        header("Location: ?mod=book&act=cart");
        exit;
        break;

    case "delete":
        $index = $_GET['index'];
        array_splice($_SESSION['cart'], $index, 1);
        header("Location: ?mod=book&act=cart");
        exit;
        break;

    case 'deleteCart':
        unset($_SESSION['cart']);
        header("Location: ?mod=book&act=cart");
        exit;
        break;

   case 'postCart':
    // Kiểm tra đăng nhập
    if (!isset($_SESSION['user'])) {
        header("Location: ?mod=user&act=login");
        exit;
    }
    
    include_once "./models/m_wallet.php";
    include_once "./models/m_history.php";
    
    $MaTK = $_SESSION['user']['MaTK'];
    $NgayMuon = date('Y-m-d');
    $NgayTra = $_SESSION['NgayTra'];
    $SoSachMuon = $_SESSION['SoSachMuon'];
    $TongTien = $_SESSION['TongTien'];
    
    // Kiểm tra số dư
    $soDuHienTai = wallet_getBalance($MaTK);
    if ($soDuHienTai < $TongTien) {
        $_SESSION['alert'] = "Số dư không đủ! Vui lòng nạp thêm tiền.";
        header("Location: ?mod=book&act=cart");
        exit;
    }
    
    // Trừ tiền và tạo đơn mượn
    if (wallet_deductMoney($MaTK, $TongTien)) {
        $MaLS = history_add($MaTK, $NgayMuon, $NgayTra, $SoSachMuon, $TongTien, 'gio-sach');
        
        foreach ($_SESSION['cart'] as $book) {
            history_addDetail($MaLS, $book['MaSach'], $book['SoLuong']);
        }
        
        $_SESSION['alert'] = "Thanh toán thành công! Đơn mượn đã được tạo."; 
        unset($_SESSION['cart']);
        header("Location: ?mod=book&act=cartSuccess");
    } else {
        $_SESSION['alert'] = "Thanh toán thất bại!";
        header("Location: ?mod=book&act=cart");
    }
    exit;
    break;

    case 'cartSuccess': 
        include_once "views/v_header.php";
        include_once "views/v_book_cartSuccess.php";
        include_once "views/v_footer.php";
        break;
    }
} else {
    header("Location: ?mod=page&act=home");
    exit;
}
