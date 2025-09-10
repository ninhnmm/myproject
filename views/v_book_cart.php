<?php if (count($cart) > 0): ?>
    <h2>Giỏ sách</h2>

    <div class="input-group">
        <div class="input-group-text">Ngày dự kiến trả</div>
        <input type="date" class="form-control" name="NgayTra" 
               value="<?= $_SESSION['NgayTra'] ?>" id="NgayTra">
        <button class="btn btn-primary" id="btnDoiNgay">Cập nhật</button>
    </div>
    <script>
        document.querySelect('#btnDoiNgay').addEventlistener('click'() =>{
            let NgayTra = document.querySelector('#Ngaytra').value;
            location.search = `?mod=book&act=cart&returnDate=${NgayTra}`;
        });
    </script>

    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Tựa sách</th>
                <th>Giá mượn</th>
                <th class="text-center">Số lượng</th>
                <th class="text-end">Thành tiền</th>
                <th class="text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $i = 1;
            $tong = 0;
            $tongSoLuong = 0;
            foreach ($cart as $sach): ?>
            <tr>
                <td><?= $i ?></td>
                <td>
                    <img src="<?= $baseUrl ?>upload/product/<?= $sach['HinhAnh'] ?>" style="width:64px">
                    <?= $sach['TuaSach'] ?>
                </td>
                <td><?= $sach['GiaMuon'] ?>đ/ngày</td>
                <td class="text-center">
                    <a href="?mod=book&act=decrease&id=<?= $sach['MaSach'] ?>" class="btn btn-sm btn-outline-primary">-</a>
                    <?= $sach['SoLuong'] ?>
                    <a href="?mod=book&act=increase&id=<?= $sach['MaSach'] ?>" class="btn btn-sm btn-outline-primary">+</a>
                </td>
                <td class="text-end"><?= number_format($sach['ThanhTien']) ?>đ</td>
                <td class="text-center">
    <a href="?mod=book&act=delete&index=<?= $i - 1 ?>" 
       class="btn btn-sm btn-outline-danger delete-item-btn"
       data-link="?mod=book&act=delete&index=<?= $i - 1 ?>">
       Xóa
    </a>
</td>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.delete-item-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault(); // chặn hành vi mặc định
        const link = this.getAttribute('data-link');

        Swal.fire({
            title: 'Xác nhận xóa?',
            text: 'Bạn có chắc muốn xóa sách này khỏi giỏ hàng?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link;
            }
        });
    });
});
</script>


            </tr>
        <?php
            $i++;
            $tong += $sach['ThanhTien'];
            $tongSoLuong += $sach['SoLuong'];
            endforeach;
            $_SESSION['TongTien'] = $tong;
            $_SESSION['SoSachMuon'] = $tongSoLuong;
        ?>
        </tbody>
        <tfoot>
    <tr>
        <th colspan="4" class="text-end">TỔNG TIỀN</th>
        <th class="text-end"><?= number_format($tong) ?>đ</th>
        <th class="text-center">
            <a href="?mod=book&act=deleteCart"
   class="btn btn-sm btn-outline-danger"
   id="deleteCartBtn2"
   data-link="?mod=book&act=deleteCart">
   Xóa hết
</a>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('deleteCartBtn2').addEventListener('click', function (e) {
    e.preventDefault(); // Ngăn chuyển hướng mặc định
    const link = this.getAttribute('data-link');
    
    Swal.fire({
        title: 'Bạn có chắc chắn?',
        text: 'Xóa toàn bộ giỏ hàng? Hành động này không thể hoàn tác!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Xóa hết',
        cancelButtonText: 'Hủy bỏ'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = link;
        }
    });
});
</script>

        </th>
    </tr>
</tfoot>

    </table>

    <button type="button" class="btn btn-lg btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">
    Đăng ký mượn
</button>
<?php else: ?>
    <div class="alert alert text-center">Bạn chưa thêm quyển sách này vào giỏ</div>
<?php endif; ?>

<!-- Modal Thanh Toán -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận thanh toán</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php 
        include_once "models/m_wallet.php";
        $soDuHienTai = isset($_SESSION['user']) ? wallet_getBalance($_SESSION['user']['MaTK']) : 0;
        $tongTien = isset($_SESSION['TongTien']) ? $_SESSION['TongTien'] : 0;
        $conLai = $soDuHienTai - $tongTien;
        ?>
        
        <div class="row">
          <div class="col-6"><strong>Số dư hiện tại:</strong></div>
          <div class="col-6 text-end"><?= number_format($soDuHienTai) ?>đ</div>
        </div>
        <div class="row">
          <div class="col-6"><strong>Tiền mượn sách:</strong></div>
          <div class="col-6 text-end text-danger"><?= number_format($tongTien) ?>đ</div>
        </div>
        <hr>
        <div class="row">
          <div class="col-6"><strong>Số dư còn lại:</strong></div>
          <div class="col-6 text-end <?= $conLai >= 0 ? 'text-success' : 'text-danger' ?>">
            <?= number_format($conLai) ?>đ
          </div>
        </div>
        
        <?php if ($conLai < 0): ?>
          <div class="alert alert-danger mt-3">
            Số dư không đủ! Vui lòng nạp thêm <?= number_format(abs($conLai)) ?>đ
          </div>
        <?php endif; ?>
      </div>
      
      <div class="modal-footer">
        <?php if ($conLai < 0): ?>
          <button type="button" class="btn btn-warning" onclick="napTien()">Nạp tiền</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <?php else: ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
          <form action="?mod=book&act=postCart" method="post" style="display: inline;">
            <button type="submit" class="btn btn-success">Xác nhận thanh toán</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
function napTien() {
    let soTienCan = <?= abs($conLai) ?>;
    let soTienNap = prompt(`Bạn cần nạp tối thiểu ${soTienCan.toLocaleString()}đ. Nhập số tiền muốn nạp:`);
    
    if (soTienNap && !isNaN(soTienNap) && parseFloat(soTienNap) >= soTienCan) {
        location.href = `?mod=user&act=addMoney&amount=${soTienNap}`;
    } else if (soTienNap) {
        alert('Số tiền nạp không hợp lệ hoặc không đủ!');
    }
}
</script>