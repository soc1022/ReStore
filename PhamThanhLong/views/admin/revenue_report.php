<?php include 'PhamThanhLong/views/shares/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
// Xử lý dữ liệu
$month = $month ?? date('m');
$year = $year ?? date('Y');
$totalRevenue = $totalRevenue ?? 0;
$totalGMV = $totalGMV ?? 0;
$orders = $orders ?? [];
?>

<style>
    body { background-color: #f8f9fa !important; }
    
    /* Card Tổng quan Gradient */
    .overview-card {
        border-radius: 16px; border: none; color: #fff; padding: 25px;
        position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s; height: 100%;
    }
    .overview-card:hover { transform: translateY(-5px); }
    .bg-gradient-blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .bg-gradient-purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    
    .card-val { font-size: 2.5rem; font-weight: 800; margin-bottom: 5px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
    .card-lbl { text-transform: uppercase; font-size: 0.85rem; font-weight: 600; opacity: 0.9; letter-spacing: 1px; }
    .card-icon-bg { position: absolute; right: -10px; bottom: -20px; font-size: 7rem; opacity: 0.2; transform: rotate(-15deg); }

    /* Chart Container */
    .chart-box {
        background: #fff; border-radius: 16px; padding: 25px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 30px; border: 1px solid #eee;
    }

    /* Table Design */
    .table-custom-wrapper { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border: 1px solid #eee; }
    .table-custom thead th { background: #fcfcfc; color: #666; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; padding: 15px 20px; border-bottom: 2px solid #eee; }
    .table-custom tbody td { padding: 15px 20px; vertical-align: middle; border-bottom: 1px solid #f8f8f8; font-size: 0.95rem; }
    .table-custom tr:hover { background-color: #f9f9f9; }

    .filter-bar { background: #fff; padding: 10px 20px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .select-clean { border: none; background: #f1f3f5; padding: 8px 15px; border-radius: 20px; font-weight: 600; color: #333; outline: none; cursor: pointer; }
</style>

<div class="container-fluid py-4 animate__animated animate__fadeIn" style="margin-top: 100px;">
    
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold text-dark m-0"><i class="fas fa-chart-line text-danger me-2"></i>Báo Cáo Doanh Thu</h2>
            <p class="text-muted m-0 mt-1">Dữ liệu kinh doanh tháng <?= $month ?>/<?= $year ?></p>
        </div>
        <form action="" method="GET" class="filter-bar mt-3 mt-md-0">
            <span class="text-secondary fw-bold small me-1">XEM THEO:</span>
            <select name="month" class="select-clean" onchange="this.form.submit()">
                <?php for($i=1; $i<=12; $i++) echo "<option value='$i' ".($i==$month?'selected':'').">Tháng $i</option>"; ?>
            </select>
            <select name="year" class="select-clean" onchange="this.form.submit()">
                <?php for($i=2023; $i<=2030; $i++) echo "<option value='$i' ".($i==$year?'selected':'').">$i</option>"; ?>
            </select>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="overview-card bg-gradient-purple">
                <div class="card-lbl"><i class="fas fa-coins me-1"></i> Doanh thu thực nhận (Phí sàn)</div>
                <div class="card-val"><?= number_format($totalRevenue) ?> <span class="fs-4">đ</span></div>
                <div class="small opacity-75">Tổng phí dịch vụ thu được từ các đơn thành công</div>
                <i class="fas fa-wallet card-icon-bg"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="overview-card bg-gradient-blue">
                <div class="card-lbl"><i class="fas fa-shopping-cart me-1"></i> Tổng giá trị giao dịch (GMV)</div>
                <div class="card-val"><?= number_format($totalGMV) ?> <span class="fs-4">đ</span></div>
                <div class="small opacity-75">Tổng tiền hàng luân chuyển qua sàn</div>
                <i class="fas fa-chart-pie card-icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="chart-box">
        <h5 class="fw-bold text-dark mb-4 ps-2 border-start border-4 border-danger ps-2">Biểu đồ biến động theo ngày</h5>
        <div style="height: 350px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="table-custom-wrapper">
        <div class="p-3 border-bottom bg-light">
            <h6 class="fw-bold m-0 text-dark"><i class="fas fa-list me-2"></i>Chi tiết đơn hàng hoàn tất</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã đơn</th>
                        <th>Thời gian</th>
                        <th>Khách hàng</th>
                        <th>Tổng giá trị</th>
                        <th>Phí sàn (5%)</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): foreach ($orders as $o): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#<?= $o->id ?></td>
                        <td class="text-muted"><?= date('H:i d/m/Y', strtotime($o->created_at)) ?></td>
                        <td><span class="fw-bold text-dark"><?= htmlspecialchars($o->name ?? 'Khách lẻ') ?></span></td>
                        <td class="fw-bold"><?= number_format($o->seller_receive + $o->platform_fee) ?> đ</td>
                        <td class="text-success fw-bold">+<?= number_format($o->platform_fee) ?> đ</td>
                        <td>
                            <?php if($o->status == 'paid_seller'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Đã giải ngân</span>
                            <?php else: ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Chờ giải ngân</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted fst-italic">Không có dữ liệu trong tháng này.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Xử lý dữ liệu Chart
$dailyData = array_fill(1, cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year), 0);
if (!empty($orders)) {
    foreach ($orders as $o) {
        $d = (int)date('d', strtotime($o->created_at));
        $dailyData[$d] += $o->platform_fee;
    }
}
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(118, 75, 162, 0.2)');
        gradient.addColorStop(1, 'rgba(118, 75, 162, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_keys($dailyData)) ?>,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: <?= json_encode(array_values($dailyData)) ?>,
                    borderColor: '#764ba2',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#764ba2'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>