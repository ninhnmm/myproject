<style>
    /* Book Detail Page Styles */
    .book-detail-container {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .book-detail-image {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform 0.3s ease;
    }

    .book-detail-image:hover {
        transform: scale(1.02);
    }

    .book-detail-image img {
        width: 100%;
        height: auto;
        border-radius: 15px;
    }

    .book-title {
        color: var(--primary-color);
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }

    .book-meta {
        background: var(--light-bg);
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 1.5rem;
    }

    .book-meta .row > div {
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .book-meta i {
        margin-right: 0.5rem;
        color: var(--secondary-color);
        width: 20px;
    }

    .book-price {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--accent-color);
        margin: 1rem 0;
        text-shadow: 2px 2px 4px rgba(231, 76, 60, 0.1);
    }

    .stock-info {
        background: var(--success-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .btn-borrow-detail {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        border: none;
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 30px;
        font-size: 1.2rem;
        font-weight: bold;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin: 1rem 0;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .btn-borrow-detail:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        color: white;
        text-decoration: none;
    }

    .book-description {
        background: var(--light-bg);
        padding: 2rem;
        border-radius: 15px;
        margin: 2rem 0;
        border-left: 5px solid var(--secondary-color);
    }

    /* Related Books Section */
    .related-books-section {
        margin: 3rem 0;
    }

    .section-header {
        color: var(--primary-color);
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .section-header i {
        margin-right: 1rem;
        color: var(--secondary-color);
    }

    .section-header::after {
        content: '';
        flex: 1;
        height: 3px;
        background: linear-gradient(to right, var(--secondary-color), transparent);
        margin-left: 2rem;
        border-radius: 2px;
    }

    .related-book-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        height: 100%;
    }

    .related-book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .related-book-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .related-book-card:hover img {
        transform: scale(1.05);
    }

    .related-book-card .card-body {
        padding: 1.5rem;
    }

    .related-book-card .card-title {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3rem;
    }

    .related-book-card .card-text {
        color: var(--success-color);
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .related-book-card .btn {
        background: var(--secondary-color);
        border: none;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 20px;
        transition: all 0.3s ease;
        width: 100%;
    }

    .related-book-card .btn:hover {
        background: var(--primary-color);
        transform: translateY(-2px);
    }

    /* Comments Section */
    .comments-section {
        margin: 3rem 0;
    }

    .comment-form {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .comment-form .form-control {
        border-radius: 10px;
        border: 2px solid var(--light-bg);
        padding: 1rem;
        transition: all 0.3s ease;
    }

    .comment-form .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }

    .comment-form .btn {
        background: var(--secondary-color);
        border: none;
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 25px;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .comment-form .btn:hover {
        background: var(--primary-color);
        transform: translateY(-2px);
    }

    .comment-item {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--secondary-color);
        transition: all 0.3s ease;
    }

    .comment-item:hover {
        transform: translateX(5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .comment-user {
        color: var(--primary-color);
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .comment-date {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }

    .comment-badge {
        background: var(--success-color);
        color: white;
        padding: 0.2rem 0.8rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-style: normal;
    }

    .comment-content {
        color: var(--dark-text);
        line-height: 1.6;
        padding: 1rem 0;
    }

    .login-prompt {
        background: var(--warning-color);
        color: white;
        padding: 1.5rem;
        border-radius: 15px;
        text-align: center;
        font-weight: bold;
        margin-bottom: 2rem;
    }

    .login-prompt a {
        color: white;
        text-decoration: underline;
    }

    /* Alert Styles */
    .alert-success {
        background: var(--success-color);
        color: white;
        border: none;
        border-radius: 15px;
        padding: 1rem 1.5rem;
        font-weight: bold;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .book-title {
            font-size: 2rem;
        }
        
        .book-price {
            font-size: 2rem;
        }
        
        .book-detail-container {
            padding: 1rem;
        }
        
        .btn-borrow-detail {
            width: 100%;
            text-align: center;
        }
        
        .section-header::after {
            display: none;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .book-detail-container,
    .related-book-card,
    .comment-item {
        animation: fadeInUp 0.6s ease-out;
    }

    .related-book-card:nth-child(1) { animation-delay: 0.1s; }
    .related-book-card:nth-child(2) { animation-delay: 0.2s; }
    .related-book-card:nth-child(3) { animation-delay: 0.3s; }
    .related-book-card:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="book-detail-container">
    <div class="row">
        <div class="col-md-6">
            <div class="book-detail-image">
                <img src="<?= $baseUrl?>upload/product/<?= $bookDetail['HinhAnh'] ?>" alt="<?= $bookDetail['TuaSach'] ?>">
            </div>
        </div>
        <div class="col-md-6">
            <h1 class="book-title"><?= $bookDetail['TuaSach'] ?></h1>
            
            <div class="book-meta">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fas fa-user-edit"></i>
                        <span>Tác giả: <strong><?= $bookDetail['TacGia'] ?></strong></span>
                    </div>
                    <div class="col-md-6">
                        <i class="fas fa-tag"></i>
                        <span>Chủ đề: <strong><?= $bookDetail['TenChuDe'] ?></strong></span>
                    </div>
                </div>
            </div>

            <div class="book-price">
                <i class="fas fa-coins"></i>
                <?= number_format($bookDetail['GiaTri']) ?>đ
            </div>
            
            <div class="stock-info">
                <i class="fas fa-warehouse"></i>
                Còn <strong><?= $bookDetail['SoLuong'] ?></strong> quyển trong thư viện
            </div>

            <?php if (isset($_SESSION['alert'])): ?>
                <div class="alert alert-success mt-3">
                    <i class="fas fa-check-circle"></i>
                    <?= $_SESSION['alert'] ?>
                </div>
            <?php endif; 
            unset($_SESSION['alert']) ?>

            <div>
                <a href="?mod=book&act=addToCart&id=<?=$bookDetail['MaSach']?>" class="btn-borrow-detail">
                    <i class="fas fa-book-reader"></i> Mượn sách ngay
                </a>
            </div>
        </div>
    </div>

    <div class="book-description">
        <h3><i class="fas fa-info-circle"></i> Mô tả sách</h3>
        <p><?= $bookDetail['MoTa'] ?></p>
    </div>
</div>

<!-- Related Books Section -->
<div class="related-books-section">
    <h2 class="section-header">
        <i class="fas fa-heart"></i>
        Có thể bạn thích đọc
    </h2>
    <div class="row">
        <?php foreach ($bookListRandom as $book): ?>
            <div class="col-md-3 col-sm-6">
                <div class="related-book-card">
                    <img src="<?=$baseUrl?>upload/product/<?=$book['HinhAnh']?>" class="card-img-top" alt="<?=$book['TuaSach']?>">
                    <div class="card-body">
                        <h5 class="card-title"><?=$book['TuaSach']?></h5>
                        <p class="card-text"><?= number_format($book['GiaTri']) ?>đ</p>
                        <a href="?mod=book&act=detail&id=<?=$book['MaSach']?>" class="btn">
                            <i class="fas fa-book-reader"></i> Mượn
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Comments Section -->
<div class="comments-section">
    <h2 class="section-header">
        <i class="fas fa-comments"></i>
        Cảm nghĩ của bạn đọc
    </h2>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="comment-form">
            <form action="?mod=comment&act=post-comment" method="post">
                <input type="hidden" name="MaSach" value="<?= $bookDetail['MaSach'] ?>">
                <div class="mb-3">
                    <label for="NoiDung" class="form-label">
                        <i class="fas fa-pen"></i> Chia sẻ cảm nghĩ của bạn:
                    </label>
                    <textarea name="NoiDung" id="NoiDung" class="form-control" rows="4" 
                              placeholder="Hãy chia sẻ cảm nghĩ của bạn về cuốn sách này..." required></textarea>
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-paper-plane"></i> Gửi bình luận
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="login-prompt">
            <i class="fas fa-sign-in-alt"></i>
            Hãy <a href="?mod=user&act=login">đăng nhập</a> để chia sẻ cảm nghĩ của bạn!
        </div>
    <?php endif; ?>

    <!-- Comments List -->
    <div class="comments-list">
        <?php foreach ($commentList as $cm): ?>
            <div class="comment-item">
    <div class="row">
        <div class="col-sm-3">
            <div class="comment-user">
                <i class="fas fa-user-circle"></i>
                <?= htmlspecialchars($cm['HoTen']) ?> <!-- Tên người dùng -->
            </div>
            <div class="comment-date">
                <i class="fas fa-calendar-alt"></i>
                <?= $cm['NgayGui'] ?> <!-- Ngày gửi -->
            </div>
        </div>
        <div class="col-sm-9">
            <div class="comment-content">
                <i class="fas fa-quote-left"></i>
                <?= htmlspecialchars($cm['NoiDung']) ?> <!-- Nội dung bình luận -->
                <i class="fas fa-quote-right"></i>
            </div>
        </div>
    </div>
</div>

        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll animation for page load
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Add loading state to borrow button
    const borrowBtn = document.querySelector('.btn-borrow-detail');
    if (borrowBtn) {
        borrowBtn.addEventListener('click', function(e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
            this.style.pointerEvents = 'none';
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.pointerEvents = 'auto';
            }, 2000);
        });
    }
    
    // Auto-resize comment textarea
    const textarea = document.querySelector('#NoiDung');
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    }
    
    // Add animation to comments on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.comment-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
});
</script>