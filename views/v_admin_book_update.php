<h2 class="my-3">Cập nhật sách</h2>

<?php if (isset($_SESSION['alert'])): ?>
    <div class="alert alert-success mt-3">
        <?= $_SESSION['alert'] ?>
    </div>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?> 
<form method="POST" action="admin.php?mod=book&act=postUpdate" 
      enctype="multipart/form-data" class="mb-3">
   <input type="hidden" name="MaSach" value="<?=$book['MaSach']?>">
  <div class="mb-3">
    <label for="TuaSach" class="form-label">Tựa sách</label>
    <input type="text" class="form-control" id="TuaSach" name="TuaSach" value="<?=$book['TuaSach']?>">
  </div>

  <div class="mb-3">
    <label for="HinhAnh" class="form-label">Hình ảnh</label>
    <img src="<?=$baseUrl?>upload/product/<?=$book['HinhAnh']?>" alt="" width="64">
    <input type="file" class="form-control" id="HinhAnh" name="HinhAnh" >
    <input type="hidden" name="HinhAnhHienTai" value="<?=$book['HinhAnh']?>">
  </div>

  <div class="mb-3">
    <label for="TacGia" class="form-label">Tác giả</label>
    <input type="text" class="form-control" name="TacGia" id="TacGia" value="<?=$book['TacGia']?>">
  </div>

  <div class="mb-3">
    <label for="GiaTri" class="form-label">Giá trị</label>
    <input type="number" class="form-control" name="GiaTri" id="GiaTri" required value="<?=$book['GiaTri']?>">
  </div>

  <div class="mb-3">
    <label for="MoTa" class="form-label">Mô tả</label>
    <textarea name="MoTa" id="MoTa" class="form-control"><?=$book['MoTa']?></textarea>
  </div>

  <div class="mb-3">
    <label for="ChuDe" class="form-label">Chủ đề</label>
    <select name="ChuDe" id="ChuDe" class="form-select">
      <?php foreach($subjectList as $subject): ?>
        <option value="<?= $subject['MaCD'] ?>" <?= $subject['MaCD'] == $book['MaCD'] ? "selected" : "" ?>>
    <?= $subject['TenChuDe'] ?>
</option>

      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label for="SoLuong" class="form-label">Số lượng</label>
    <input type="number" class="form-control" name="SoLuong" id="SoLuong" required value="<?=$book['SoLuong']?>">
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="GhimTrangChu" id="GhimTrangChu" value="1" <?= $book['GhimTrangChu']
 == 1 ? "checked" : "" ?>>
    <label class="form-check-label" for="GhimTrangChu">
      Ghim lên trang chủ
    </label>
  </div>

  <button type="submit" class="btn btn-primary">Lưu</button>
</form>