<h2>Ví tiền của tôi</h2>

<?php
include_once "models/m_wallet.php";
$soDu = wallet_getBalance($_SESSION['user']['MaTK']);
?>

<div class="card">
  <div class="card-body">
    <h3 class="text-center">Số dư hiện tại</h3>
    <h1 class="text-center text-success"><?= number_format($soDu) ?>đ</h1>
  </div>
</div>

<div class="mt-4">
  <h4>Nạp tiền</h4>
  
  <!-- Chọn phương thức thanh toán -->
  <div class="row mb-3">
    <div class="col-12">
      <label class="form-label">Chọn phương thức thanh toán:</label>
      <select id="paymentMethod" class="form-select">
        <option value="MoMo">MoMo</option>
        <option value="ZaloPay">ZaloPay</option>
        <option value="VNPAY">VNPAY</option>
        <option value="ShopeePay">ShopeePay</option>
        <option value="Banking">Chuyển khoản ngân hàng</option>
        <option value="ATM">Thẻ ATM nội địa</option>
        <option value="CreditCard">Thẻ tín dụng</option>
      </select>
    </div>
  </div>

  <!-- Chọn số tiền nạp -->
  <div class="row">
    <div class="col-md-6">
      <label class="form-label">Chọn nhanh:</label>
      <div class="d-grid gap-2">
        <button class="btn btn-outline-primary" onclick="napTien(50000)">50,000đ</button>
        <button class="btn btn-outline-primary" onclick="napTien(100000)">100,000đ</button>
        <button class="btn btn-outline-primary" onclick="napTien(200000)">200,000đ</button>
        <button class="btn btn-outline-primary" onclick="napTien(500000)">500,000đ</button>
        <button class="btn btn-outline-primary" onclick="napTien(1000000)">1,000,000đ</button>
      </div>
    </div>
    
    <div class="col-md-6">
      <label class="form-label">Nhập số tiền tùy chỉnh:</label>
      <div class="input-group mb-2">
        <input type="number" class="form-control" id="customAmount" 
               placeholder="Tối thiểu 10,000đ" min="10000">
        <span class="input-group-text">đ</span>
      </div>
      <button class="btn btn-primary w-100" onclick="napTienTuyChinh()">
        Nạp số tiền này
      </button>
    </div>
  </div>

  <!-- Thông tin -->
  <div class="alert alert-info mt-3">
    <h6>Thông tin:</h6>
    <ul class="mb-0">
      <li>Số tiền nạp tối thiểu: <strong>10,000đ</strong></li>
      <li>Số tiền nạp tối đa: <strong>50,000,000đ</strong></li>
      <li>Giao dịch được xử lý trong 5-10 phút</li>
    </ul>
  </div>
</div>

<?php if ($_SERVER['SERVER_NAME'] === 'localhost'): ?>
<div class="mt-4 border p-3 bg-warning bg-opacity-25 rounded">
    <h5>Test Mode (Chỉ hiện khi development)</h5>
    <div class="d-flex gap-2">
        <button class="btn btn-warning btn-sm" onclick="location.href='?mod=user&act=addTestMoney&amount=50000'">
            Thêm 50k test
        </button>
        <button class="btn btn-warning btn-sm" onclick="location.href='?mod=user&act=addTestMoney&amount=100000'">
            Thêm 100k test
        </button>
        <button class="btn btn-warning btn-sm" onclick="location.href='?mod=user&act=addTestMoney&amount=500000'">
            Thêm 500k test
        </button>
    </div>
</div>
<?php endif; ?>

<script>
function napTien(amount) {
    const method = document.getElementById('paymentMethod').value;
    
    let message = `Xác nhận nạp tiền:\n`;
    message += `• Số tiền: ${amount.toLocaleString()}đ\n`;
    message += `• Phương thức: ${getMethodName(method)}\n\n`;
    message += `Bạn có chắc muốn tiếp tục?`;
    
    if (confirm(message)) {
        location.href = `?mod=user&act=addMoney&amount=${amount}&method=${method}`;
    }
}

function napTienTuyChinh() {
    const amount = parseFloat(document.getElementById('customAmount').value);
    
    if (!amount || isNaN(amount) || amount <= 0) {
        alert('Vui lòng nhập số tiền hợp lệ!');
        return;
    }
    
    if (amount < 10000) {
        alert('Số tiền nạp tối thiểu là 10,000đ!');
        return;
    }
    
    if (amount > 50000000) {
        alert('Số tiền nạp tối đa là 50,000,000đ!');
        return;
    }
    
    napTien(amount);
}

function getMethodName(method) {
    const methods = {
        'MoMo': 'MoMo',
        'ZaloPay': 'ZaloPay', 
        'VNPAY': 'VNPAY',
        'ShopeePay': 'ShopeePay',
        'Banking': 'Chuyển khoản ngân hàng',
        'ATM': 'Thẻ ATM',
        'CreditCard': 'Thẻ tín dụng'
    };
    return methods[method] || method;
}
</script>