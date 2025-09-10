<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Thanh toán qua MoMo</h4>
                </div>
                <div class="card-body text-center">
                    <!-- QR Code giả lập -->
                    <div class="mb-4">
                        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8/5+hHgAHggJ/PchI7wAAAABJRU5ErkJggg==" 
                             style="width: 200px; height: 200px; border: 2px solid #ddd; background: #f8f9fa;" 
                             class="mb-3"
                             alt="QR Code MoMo">
                        <div style="position: relative; top: -120px; color: #666;">
                            <i class="fa-solid fa-qrcode" style="font-size: 60px;"></i><br>
                            <small>QR Code MoMo</small>
                        </div>
                    </div>
                    
                    <h5 class="mb-3">Thông tin giao dịch</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Mã giao dịch:</strong></td>
                            <td><?= $transaction['transaction_id'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>Số tiền nạp:</strong></td>
                            <td><?= number_format($transaction['amount']) ?>đ</td>
                        </tr>
                        <?php if($transaction['bonus'] > 0): ?>
                        <tr>
                            <td><strong>Bonus:</strong></td>
                            <td class="text-success">+<?= number_format($transaction['bonus']) ?>đ</td>
                        </tr>
                        <?php endif; ?>
                        <tr class="table-success">
                            <td><strong>Tổng nhận:</strong></td>
                            <td><strong><?= number_format($transaction['total']) ?>đ</strong></td>
                        </tr>
                    </table>
                    
                    <div class="alert alert-info">
                        <strong>Hướng dẫn thanh toán:</strong><br>
                        1. Mở ứng dụng MoMo trên điện thoại<br>
                        2. Chọn "Quét QR" và quét mã QR phía trên<br>
                        3. Xác nhận thông tin và thanh toán<br>
                        4. Quay lại đây và nhấn "Tôi đã thanh toán"
                    </div>
                    
                    <!-- Countdown timer -->
                    <div class="alert alert-warning">
                        Giao dịch sẽ hết hạn sau: <span id="countdown" class="fw-bold">15:00</span>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-success btn-lg" onclick="xacNhanDaThanhToan()">
                            Tôi đã thanh toán
                        </button>
                        <button class="btn btn-secondary" onclick="huyGiaoDich()">
                            Hủy giao dịch
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Countdown timer
let timeLeft = 15 * 60; // 15 phút
function updateCountdown() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    document.getElementById('countdown').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    if (timeLeft <= 0) {
        alert('Giao dịch đã hết hạn!');
        location.href = '?mod=user&act=cancelPayment';
        return;
    }
    
    timeLeft--;
    setTimeout(updateCountdown, 1000);
}
updateCountdown();

function xacNhanDaThanhToan() {
    if (confirm('Bạn đã hoàn tất thanh toán qua MoMo?')) {
        // Giả lập kiểm tra thanh toán
        showLoading();
        setTimeout(() => {
            location.href = '?mod=user&act=confirmPayment';
        }, 2000);
    }
}

function huyGiaoDich() {
    if (confirm('Bạn có chắc muốn hủy giao dịch này?')) {
        location.href = '?mod=user&act=cancelPayment';
    }
}

function showLoading() {
    document.body.innerHTML += `
        <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <div class="spinner-border text-primary mb-2"></div>
                        <p>Đang xác nhận thanh toán...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
}
</script>