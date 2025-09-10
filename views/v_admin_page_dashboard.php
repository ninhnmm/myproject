
          <h2 class="my-3">Tổng quan</h2>
          <div class="row">
            <div class="col-md-3">
              <div class="card text-primary mb-3">
                <div class="card-body">
                  <h5 class="card-title">Đầu sách</h5>
                  <p class="card-text fs-1 text-center"><?= number_format($soSach) ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-success mb-3">
                <div class="card-body">
                  <h5 class="card-title">Bạn đọc</h5>
                  <p class="card-text fs-1 text-center"><?= number_format($soBanDoc) ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-warning mb-3">
                <div class="card-body">
                  <h5 class="card-title">Chủ đề</h5>
                  <p class="card-text fs-1 text-center"><?= number_format($soChuDe) ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-danger mb-3">
                <div class="card-body">
                  <h5 class="card-title">Lượt mượn</h5>
                  <p class="card-text fs-1 text-center"><?= number_format($soLuotMuon) ?></p>
                </div>
              </div>
            </div>
          </div>
       
          <div id="myChart" style="max-width:700px; height:400px"></div>
          <script src="https://www.gstatic.com/charts/loader.js"></script>
          

          <script>
google.charts.load('current',{packages:['corechart']});
google.charts.setOnLoadCallback(drawChart);


function drawChart() {
  const data = google.visualization.arrayToDataTable([
    ['Tháng/Năm', 'Doanh thu (VNĐ)'],
    <?php foreach ($ThongKeDoanhThu as $tk): ?>[
      '<?= $tk['Thang'] ?>/<?= $tk['Nam'] ?>', <?= $tk['DoanhThu'] ?>
    ],
    <?php endforeach; ?>
  ]);

  const options = {
    title: 'Doanh thu theo tháng',
    hAxis: {
      title: 'Doanh thu (VNĐ)'
    },
    vAxis: {
      title: 'Tháng/Năm'
    }
  };

  const chart = new google.visualization.BarChart(document.getElementById('myChart'));
  chart.draw(data, options);
}

</script>
