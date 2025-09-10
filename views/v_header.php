<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thư viện Thành phố Hồ Chí Minh (NIN Lib)</title>
    <link href="<?=$baseUrl?>/template/bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-bg: #ecf0f1;
            --dark-text: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
        }

        /* Header Styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: var(--shadow);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 2rem;
            font-weight: bold;
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        /* Hero Carousel */
        .hero-carousel {
            margin: 2rem 0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .carousel-item img {
            height: 400px;
            object-fit: cover;
            filter: brightness(0.8);
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            padding: 2rem;
        }

        /* Search Bar */
        .search-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }

        .search-title {
            color: var(--primary-color);
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .search-title i {
            margin-right: 0.5rem;
            color: var(--secondary-color);
        }

        .search-container .form-control {
            border-radius: 25px 0 0 25px;
            border: 2px solid var(--secondary-color);
            padding: 0.8rem 1.2rem;
        }

        .search-container .btn {
            border-radius: 0 25px 25px 0;
            background: var(--secondary-color);
            border: 2px solid var(--secondary-color);
            padding: 0.8rem 1.5rem;
        }

        /* User Menu */
        .user-menu {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 0.5rem 1rem;
        }

        .wallet-balance {
            background: var(--success-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        /* Dropdown Menus */
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: var(--shadow);
            border: none;
        }

        .dropdown-item {
            padding: 0.7rem 1.2rem;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: var(--light-bg);
            transform: translateX(5px);
        }

        .dropdown-item i {
            margin-right: 0.5rem;
            width: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .hero-carousel .carousel-item img {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="?mod=page&act=home">
                <i class="fas fa-book-open"></i> NIN Lib
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?mod=page&act=home">
                            <i class="fas fa-home"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-list"></i> Chủ đề
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-book"></i> Tiểu thuyết</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-search"></i> Trinh thám</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-images"></i> Truyện tranh</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-graduation-cap"></i> SGK</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="?mod=book&act=cart">
                                <i class="fas fa-shopping-cart"></i> Giỏ sách
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-menu" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> Xin chào, <?= $_SESSION['user']['HoTen'] ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle"></i> Thông tin tài khoản</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-history"></i> Lịch sử mượn sách</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="?mod=user&act=wallet">
                                        <i class="fas fa-wallet"></i> Số dư: 
                                        <span class="wallet-balance">
                                            <?php
                                            include_once "models/m_wallet.php";
                                            echo number_format(wallet_getBalance($_SESSION['user']['MaTK']));
                                            ?>đ
                                        </span>
                                    </a>
                                </li>
                                <?php if($_SESSION['user']['Quyen'] > 0):?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="admin.php?mod=page&act=dashboard">
                                        <i class="fas fa-cog"></i> Quản lý
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="?mod=user&act=logout">
                                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="?mod=user&act=login">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?mod=user&act=register">
                                <i class="fas fa-user-plus"></i> Đăng ký
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-3">
        <?php if (isset($_GET['mod']) && $_GET['mod'] == "page" && 
                  isset($_GET['act']) && $_GET['act'] == 'home'): ?>
            <!-- Hero Carousel for Homepage -->
            <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="<?=$baseUrl?>template/anh1.jpg" class="d-block w-100" alt="Thư viện sách">
                        <div class="carousel-caption d-none d-md-block">
                            <h2><i class="fas fa-book-open"></i> Chào mừng đến với NIN Library</h2>
                            <p>Khám phá kho tàng tri thức vô tận với hàng ngàn đầu sách chất lượng</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="<?=$baseUrl?>template/anh2.jpg" class="d-block w-100" alt="Đọc sách">
                        <div class="carousel-caption d-none d-md-block">
                            <h2><i class="fas fa-graduation-cap"></i> Học tập không giới hạn</h2>
                            <p>Nâng cao kiến thức với các đầu sách giáo khoa và tham khảo</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="<?=$baseUrl?>template/anh3.jpg" class="d-block w-100" alt="Thư viện hiện đại">
                        <div class="carousel-caption d-none d-md-block">
                            <h2><i class="fas fa-heart"></i> Yêu thích đọc sách</h2>
                            <p>Tìm kiếm và mượn sách yêu thích một cách dễ dàng</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-3">
                <?php
$currentPage = $_GET['mod'] ?? '';
$currentAct = $_GET['act'] ?? '';

// Chỉ hiển thị ở trang chủ
$showSearch = ($currentPage == 'page' && $currentAct == 'home');

// Ẩn thanh tìm kiếm ở các trang đặc biệt (không cần thiết nữa nhưng vẫn giữ để tránh lỗi)
$hideSearch = ($currentPage == 'user' && 
              ($currentAct == 'wallet' || 
               $currentAct == 'addMoney' ||
               $currentAct == 'login' ||
               $currentAct == 'register' ||
               strpos($currentAct, 'payment') !== false));

if ($showSearch && !$hideSearch):
?>
<div class="search-container">
    <div class="search-title">
        <i class="fas fa-search"></i>
        Tìm kiếm sách
    </div>
    <form action="?mod=search&act=search" method="get">
        <input type="hidden" name="mod" value="search">
        <input type="hidden" name="act" value="search">
        <div class="input-group">
            <input type="text" class="form-control" name="keyword" 
                   placeholder="Nhập tựa sách cần tìm..." 
                   value="<?= $_GET['keyword'] ?? '' ?>">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-search"></i> Tìm
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

            </div>
            <div class="col-md-<?= ($showSearch && !$hideSearch) ? '9' : '12' ?>">