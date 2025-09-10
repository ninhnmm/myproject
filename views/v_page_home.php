<style>
    /* Book Cards */
    .book-section {
        margin: 3rem 0;
    }

    .section-title {
        color: var(--primary-color);
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
    }

    .section-title::after {
        content: '';
        width: 100px;
        height: 4px;
        background: linear-gradient(to right, var(--secondary-color), var(--accent-color));
        display: block;
        margin: 1rem auto;
        border-radius: 2px;
    }

    .book-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        height: 100%;
    }

    .book-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .book-image {
        position: relative;
        overflow: hidden;
        height: 300px;
    }

    .book-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .book-card:hover .book-image img {
        transform: scale(1.05);
    }

    .book-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--accent-color);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: bold;
    }

    .book-badge.new {
        background: var(--success-color);
    }

    .book-content {
        padding: 1.5rem;
    }

    .book-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 0.8rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3.2rem;
    }

    .book-price {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--success-color);
        margin-bottom: 1rem;
    }

    .btn-borrow {
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        border: none;
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 25px;
        font-weight: bold;
        transition: all 0.3s ease;
        width: 100%;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-borrow:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        color: white;
        text-decoration: none;
    }

    /* Loading Animation */
    .book-card {
        animation: fadeInUp 0.6s ease-out;
    }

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

    @media (max-width: 768px) {
        .section-title {
            font-size: 2rem;
        }
        
        .book-image {
            height: 250px;
        }
    }
</style>

<!-- Featured Books Section -->
<div class="book-section">
    <h2 class="section-title">
        <i class="fas fa-star" style="color: var(--warning-color);"></i>
        Sách nổi bật
    </h2>
    <div class="row">
        <?php foreach ($bookListHightLight as $book): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="book-card" style="animation-delay: <?= array_search($book, $bookListHightLight) * 0.1 ?>s;">
                    <div class="book-image">
                        <img src="<?=$baseUrl?>upload/product/<?=$book['HinhAnh']?>" alt="<?=$book['TuaSach']?>">
                        <div class="book-badge">Nổi bật</div>
                    </div>
                    <div class="book-content">
                        <h5 class="book-title"><?=$book['TuaSach']?></h5>
                        <div class="book-price"><?= number_format($book['GiaTri']) ?> đ</div>
                        <a href="?mod=book&act=detail&id=<?=$book['MaSach']?>" class="btn-borrow">
                            <i class="fas fa-book-reader"></i> Mượn ngay
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- New Books Section -->
<div class="book-section">
    <h2 class="section-title">
        <i class="fas fa-plus-circle" style="color: var(--success-color);"></i>
        Sách mới
    </h2>
    <div class="row">
        <?php foreach ($bookListNew as $book): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="book-card" style="animation-delay: <?= array_search($book, $bookListNew) * 0.1 ?>s;">
                    <div class="book-image">
                        <img src="<?=$baseUrl?>upload/product/<?=$book['HinhAnh']?>" alt="<?=$book['TuaSach']?>">
                        <div class="book-badge new">Mới</div>
                    </div>
                    <div class="book-content">
                        <h5 class="book-title"><?=$book['TuaSach']?></h5>
                        <div class="book-price"><?= number_format($book['GiaTri']) ?> đ</div>
                        <a href="?mod=book&act=detail&id=<?=$book['MaSach']?>" class="btn-borrow">
                            <i class="fas fa-book-reader"></i> Mượn ngay
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading state to borrow buttons
    document.querySelectorAll('.btn-borrow').forEach(button => {
        button.addEventListener('click', function(e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
            this.style.pointerEvents = 'none';
            
            // Allow navigation to continue
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.pointerEvents = 'auto';
            }, 2000);
        });
    });

    // Intersection Observer for animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.book-card').forEach(card => {
        card.style.animationPlayState = 'paused';
        observer.observe(card);
    });
});
</script>