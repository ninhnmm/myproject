<div class="container mt-4">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filter-section">
                <h5>Bộ lọc</h5>
                
                <form action="?mod=search&act=search" method="get">
                    <input type="hidden" name="mod" value="search">
                    <input type="hidden" name="act" value="search">
                    <input type="hidden" name="keyword" value="<?= $_GET['keyword'] ?? '' ?>">
                    
                    <!-- Category Filter -->
                    <div class="mb-3">
                        <h6>Chủ đề</h6>
                        <select name="category" class="form-select">
                            <option value="">Tất cả</option>
                            <?php foreach($subjectList as $subject): ?>
                                <option value="<?= $subject['MaCD'] ?>" 
                                        <?= ($_GET['category'] ?? '') == $subject['MaCD'] ? 'selected' : '' ?>>
                                    <?= $subject['TenChuDe'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="mb-3">
                        <h6>Sắp xếp</h6>
                        <select name="sort" class="form-select">
                            <option value="newest" <?= ($_GET['sort'] ?? '') == 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="price_asc" <?= ($_GET['sort'] ?? '') == 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                            <option value="price_desc" <?= ($_GET['sort'] ?? '') == 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                            <option value="name_asc" <?= ($_GET['sort'] ?? '') == 'name_asc' ? 'selected' : '' ?>>Tên A-Z</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Áp dụng</button>
                </form>
            </div>
        </div>

        <!-- Results -->
        <div class="col-lg-9">
            <?php if(isset($_GET['keyword']) && $_GET['keyword']): ?>
                <div class="search-stats mb-3">
                    <h6>Kết quả tìm kiếm cho: "<strong><?= htmlspecialchars($_GET['keyword']) ?></strong>"</h6>
                    <small class="text-muted">Tìm thấy <?= $totalResults ?> kết quả</small>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php if(empty($searchResults)): ?>
                    <div class="col-12 text-center py-5">
                        <h4>Không tìm thấy kết quả</h4>
                        <p>Thử từ khóa khác hoặc xem các sách gợi ý bên dưới</p>
                        
                        <?php if(!empty($suggestedBooks)): ?>
                            <h5 class="mt-4">Có thể bạn quan tâm</h5>
                            <div class="row">
                                <?php foreach($suggestedBooks as $book): ?>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <img src="<?= $baseUrl ?>upload/product/<?= $book['HinhAnh'] ?>" 
                                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                                            <div class="card-body">
                                                <h6><?= $book['TuaSach'] ?></h6>
                                                <p><?= number_format($book['GiaTri']) ?>đ</p>
                                                <a href="?mod=book&act=detail&id=<?= $book['MaSach'] ?>" 
                                                   class="btn btn-sm btn-primary">Xem chi tiết</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach($searchResults as $book): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100">
                                <img src="<?= $baseUrl ?>upload/product/<?= $book['HinhAnh'] ?>" 
                                     class="card-img-top" style="height: 250px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= $book['TuaSach'] ?></h5>
                                    <p class="card-text">Tác giả: <?= $book['TacGia'] ?></p>
                                    <p class="card-text flex-grow-1"><?= substr($book['MoTa'], 0, 100) ?>...</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-danger"><?= number_format($book['GiaTri']) ?>đ</span>
                                            <small class="text-success">Còn <?= $book['SoLuong'] ?> quyển</small>
                                        </div>
                                        <div class="mt-2">
                                            <a href="?mod=book&act=detail&id=<?= $book['MaSach'] ?>" 
                                               class="btn btn-primary">Xem chi tiết</a>
                                            <a href="?mod=book&act=addToCart&id=<?= $book['MaSach'] ?>" 
                                               class="btn btn-outline-primary">Mượn</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?mod=search&act=search&keyword=<?= urlencode($_GET['keyword'] ?? '') ?>&page=<?= $page-1 ?>">Trước</a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?mod=search&act=search&keyword=<?= urlencode($_GET['keyword'] ?? '') ?>&page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?mod=search&act=search&keyword=<?= urlencode($_GET['keyword'] ?? '') ?>&page=<?= $page+1 ?>">Sau</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>