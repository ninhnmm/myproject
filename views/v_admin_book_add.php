<h2 class="my-3">Thêm sách</h2>
<form method="POST" action="admin.php?mod=book&act=postAdd" 
      enctype="multipart/form-data" class="mb-3">

  <div class="mb-3">
    <label for="TuaSach" class="form-label">Tựa sách</label>
    <input type="text" class="form-control" id="TuaSach" name="TuaSach">
  </div>

  <div class="mb-3">
    <label for="HinhAnh" class="form-label">Hình ảnh</label>
    <input type="file" class="form-control" id="HinhAnh" name="HinhAnh">
  </div>

  <div class="mb-3">
    <label for="TacGia" class="form-label">Tác giả</label>
    <input type="text" class="form-control" name="TacGia" id="TacGia">
  </div>

  <div class="mb-3">
    <label for="GiaTri" class="form-label">Giá trị</label>
    <input type="number" class="form-control" name="GiaTri" id="GiaTri" required>
  </div>

  <div class="mb-3">
    <label for="MoTa" class="form-label">Mô tả</label>
    <textarea name="MoTa" id="MoTa" class="form-control"></textarea>
  </div>

  <div class="mb-3">
    <label for="ChuDe" class="form-label">Chủ đề</label>
    <select name="ChuDe" id="ChuDe" class="form-select">
      <?php foreach($subjectList as $subject): ?>
        <option value="<?= $subject['MaCD'] ?>"><?= $subject['TenChuDe'] ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label for="SoLuong" class="form-label">Số lượng</label>
    <input type="number" class="form-control" name="SoLuong" id="SoLuong" required>
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="GhimTrangChu" id="GhimTrangChu" value="1">
    <label class="form-check-label" for="GhimTrangChu">
      Ghim lên trang chủ
    </label>
  </div>

  <button type="submit" class="btn btn-primary">Tạo mới</button>
</form>
