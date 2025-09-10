<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Chuyển khoản ngân hàng</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Thông tin chuyển khoản</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <table class="table table-borderless mb-0">
                                        <tr>
                                            <td><strong>Ngân hàng:</strong></td>
                                            <td>Vietcombank</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Số tài khoản:</strong></td>
                                            <td>
                                                <span id="accountNumber">1234567890</span>
                                                <button class="btn btn-sm btn-outline-primary ms-2" 
                                                        onclick="copyToClipboard('1234567890')">Sao chép</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Chủ tài khoản:</strong></td>
                                            <td>THU VIEN THANH PHO</td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td><strong>Số tiền:</strong></td>
                                            <td>
                                                <span id="amount"><?= number_format($transaction['amount']) ?></span>
                                                <button class="btn btn-sm btn-outline-warning ms-2" 
                                                        onclick="copyToClipboard('<?= $transaction['amount'] ?>')">Sao chép</button>
                                            </td>
                                        </tr>
                                        <tr class="table-info">
                                            <td><strong>Nội dung:</strong></td>
                                            <td>
                                                <span id="content">NAP <?= $transaction['transaction_id'] ?></span>
                                                <button class="btn btn-sm btn-outline-info ms-2" 
                                                        onclick="copyToClipboard('NAP <?= $transaction['transaction_id'] ?>')">Sao chép</button>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mt-3">
                                <strong>Lưu ý quan trọng:</strong><br>
                                • Chuyển đúng số tiền: <?= number_format($transaction['amount']) ?>đ<br>
                                • Ghi đúng nội dung: NAP <?= $transaction['transaction_id'] ?><br>
                                • Giao dịch sẽ được xử lý trong 5-10 phút
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Chi tiết giao dịch</h5>
                            <table class="table">
                                <tr>
                                    <td>Mã giao dịch:</td>
                                    <td><?= $transaction['transaction_id'] ?></td>
                                </tr>
                                <tr>
                                    <td>Số tiền nạp:</td>
                                    <td><?= number_format($transaction['amount']) ?>đ</td>
                                </tr>
                                <?php if($transaction['bonus'] > 0): ?>
                                <tr>
                                    <td>Bonus:</td>
                                    <td class="text-success">+<?= number_format($transaction['bonus']) ?>đ</td>
                                </tr>
                                <?php endif; ?>
                                <tr class="table-success">
                                    <td><strong>Tổng nhận:</strong></td>
                                    <td><strong><?= number_format($transaction['total']) ?>đ</strong></td>
                                </tr>
                            </table>