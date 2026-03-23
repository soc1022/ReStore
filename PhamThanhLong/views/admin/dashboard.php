<?php include 'PhamThanhLong/views/shares/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* === 1. PREMIUM DASHBOARD THEME === */
    :root { 
        --tet-red: #d90429; 
        --tet-dark: #2b2d42;
        --tet-gold: #ffd700; 
        --bg-body: #f3f4f6;
        --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    body { background-color: var(--bg-body); font-family: 'Inter', system-ui, sans-serif; }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #fff, #f8f9fa); padding: 25px 30px; border-bottom: 1px solid #e5e7eb;
        margin-bottom: 30px; margin-top: -20px; margin-left: -20px; margin-right: -20px;
        display: flex; justify-content: space-between; align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .page-title h1 { font-size: 26px; font-weight: 800; color: #1f2937; margin: 0; letter-spacing: -0.5px; }
    .page-title small { color: #6b7280; font-size: 15px; font-weight: 500; display: block; margin-top: 4px; }
    
    /* Stat Cards (3D Effect) */
    .stat-card {
        background: #fff; border-radius: 16px; overflow: hidden; border: none;
        box-shadow: var(--card-shadow); transition: all 0.3s ease; height: 100%; position: relative;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: currentColor; opacity: 0.5; }
    
    .stat-body { padding: 24px; display: flex; justify-content: space-between; align-items: start; }
    .stat-title { text-transform: uppercase; font-size: 12px; font-weight: 700; color: #9ca3af; letter-spacing: 1.2px; margin-bottom: 8px; }
    .stat-value { font-size: 28px; font-weight: 900; color: #111827; margin: 0; }
    .stat-icon-wrapper { 
        width: 56px; height: 56px; border-radius: 12px; display: flex; align-items: center; justify-content: center; 
        font-size: 24px; background: rgba(0,0,0,0.03); transition: 0.3s;
    }
    .stat-card:hover .stat-icon-wrapper { transform: scale(1.1) rotate(10deg); }
    
    /* Footer Link */
    a.stat-footer {
        display: flex; align-items: center; justify-content: space-between;
        background: #f9fafb; border-top: 1px solid #f3f4f6; padding: 12px 24px;
        font-size: 13px; font-weight: 600; text-decoration: none; transition: 0.2s; color: #4b5563;
    }
    a.stat-footer:hover { background: #f3f4f6; color: #111827; padding-right: 20px; }

    /* Card Variations */
    .card-primary { color: #3b82f6; } .card-primary .stat-icon-wrapper { color: #3b82f6; background: #eff6ff; }
    .card-warning { color: #f59e0b; } .card-warning .stat-icon-wrapper { color: #f59e0b; background: #fffbeb; }
    .card-success { color: #10b981; } .card-success .stat-icon-wrapper { color: #10b981; background: #ecfdf5; }
    .card-danger  { color: #ef4444; } .card-danger .stat-icon-wrapper  { color: #ef4444; background: #fef2f2; }

    /* === 2. TABS & PANELS === */
    .nav-pills { gap: 10px; background: #fff; padding: 10px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: inline-flex; }
    .nav-pills .nav-link { 
        border-radius: 8px; color: #6b7280; font-weight: 600; padding: 10px 20px; transition: all 0.2s;
    }
    .nav-pills .nav-link:hover { background: #f3f4f6; color: #111827; }
    .nav-pills .nav-link.active { 
        background: var(--tet-dark); color: #fff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
    }

    .panel { background: #fff; border: none; border-radius: 16px; box-shadow: var(--card-shadow); margin-bottom: 30px; overflow: hidden; }
    .panel-header { 
        padding: 20px 25px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; 
        background: #fff; 
    }
    .panel-title { font-size: 18px; font-weight: 700; color: #111827; margin: 0; display: flex; align-items: center; gap: 10px; }
    
    /* Table Styling */
    .table-custom th { background: #f9fafb; color: #6b7280; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; padding: 15px; border-bottom: 1px solid #e5e7eb; }
    .table-custom td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #f3f4f6; color: #374151; font-size: 14px; }
    .table-custom tr:last-child td { border-bottom: none; }
    .table-custom tr:hover td { background: #f9fafb; }

    /* Badge Status */
    .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .st-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
    .st-completed { background: #ecfdf5; color: #047857; border: 1px solid #d1fae5; }
    .st-paid_seller { background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }

    /* === 3. SETTINGS SECTION (ĐẲNG CẤP) === */
    .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; padding: 20px; }
    .setting-item { 
        background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; 
        transition: 0.2s; display: flex; align-items: center; justify-content: space-between;
    }
    .setting-item:hover { background: #fff; border-color: #cbd5e1; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
    .setting-info h5 { font-size: 15px; font-weight: 700; margin: 0 0 5px; color: #1e293b; }
    .setting-info p { margin: 0; font-size: 13px; color: #64748b; }
    
    /* Toggle Switch Xịn */
    .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .4s; border-radius: 34px; }
    .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
    input:checked + .slider { background-color: var(--tet-dark); }
    input:checked + .slider:before { transform: translateX(24px); }

    /* Hoa rơi */
    #tet-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 9999; }
    .petal { position: absolute; width: 15px; height: 15px; opacity: 0.8; animation: fall linear infinite; }
    .petal.mai { background: #ffd700; border-radius: 50% 0 50% 50%; box-shadow: 0 0 5px #ffeb3b; }
    .petal.dao { background: #ffb6c1; border-radius: 0 50% 50% 50%; box-shadow: 0 0 5px #ff69b4; }
    @keyframes fall { 0% { transform: translateY(-10vh) translateX(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(100vh) translateX(100px) rotate(360deg); opacity: 0; } }
</style>

<div id="tet-canvas"></div>

<div class="container-fluid pb-5">

    <div class="page-header rounded-4">
        <div class="page-title">
            <h1>Tổng Quan <small>Bảng điều khiển quản trị viên</small></h1>
        </div>
        <div>
            <span class="badge bg-dark text-white rounded-pill px-4 py-2 shadow-sm fs-6">
                <i class="fas fa-crown text-warning me-2"></i> Admin Control
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card card-primary">
                <div class="stat-body">
                    <div>
                        <div class="stat-title">Đơn Mới</div>
                        <div class="stat-value"><?= number_format($newOrders) ?></div>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-shopping-bag"></i></div>
                </div>
                <a href="<?= BASE_URL ?>/product/tracking?status=pending" class="stat-footer">
                    <span>Xem chi tiết</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card card-warning">
                <div class="stat-body">
                    <div>
                        <div class="stat-title">Tiền Giữ Hộ (COD)</div>
                        <div class="stat-value"><?= number_format($holdingMoney) ?> <small class="fs-6 text-muted">đ</small></div>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-wallet"></i></div>
                </div>
                <a href="#" onclick="document.querySelector('#tab-payout-btn').click()" class="stat-footer">
                    <span>Cần giải ngân ngay</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card card-success">
                <div class="stat-body">
                    <div>
                        <div class="stat-title">Doanh Thu (5%)</div>
                        <div class="stat-value"><?= number_format($totalRevenue) ?> <small class="fs-6 text-muted">đ</small></div>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-chart-pie"></i></div>
                </div>
                <a href="<?= BASE_URL ?>/product/revenueReport" class="stat-footer">
                    <span>Báo cáo chi tiết</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card card-danger">
                <div class="stat-body">
                    <div>
                        <div class="stat-title">Thành Viên</div>
                        <div class="stat-value"><?= $totalMembers ?></div>
                    </div>
                    <div class="stat-icon-wrapper"><i class="fas fa-users"></i></div>
                </div>
                <a href="<?= BASE_URL ?>/account/manageUsers" class="stat-footer">
                    <span>Quản lý tài khoản</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="tab-products-btn" data-bs-toggle="pill" data-bs-target="#tab-products">
                    <i class="fas fa-check-circle me-2"></i>Duyệt Tin
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link position-relative" id="tab-payout-btn" data-bs-toggle="pill" data-bs-target="#tab-payout">
                    <i class="fas fa-money-bill-wave me-2"></i>Giải Ngân
                    <?php 
                        $payoutCount = 0;
                        foreach($orders as $o) if($o->status == 'completed') $payoutCount++;
                        if($payoutCount > 0): 
                    ?>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    <?php endif; ?>
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-chart">
                    <i class="fas fa-chart-area me-2"></i>Thống Kê
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-settings">
                    <i class="fas fa-sliders-h me-2"></i>Cài Đặt Hệ Thống
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="pills-tabContent">
        
        <div class="tab-pane fade show active" id="tab-products">
            <div class="panel">
                <div class="panel-header">
                    <h3 class="panel-title"><i class="fas fa-box-open text-primary"></i> Danh sách chờ duyệt</h3>
                    <div class="input-group w-auto">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Tìm kiếm tin..." style="width: 200px;">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Sản phẩm</th>
                                <th>Người bán</th>
                                <th>Giá niêm yết</th>
                                <th>Trạng thái</th>
                                <th class="text-end pe-4">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($adminProducts as $p): 
                                $stLabel = ''; $stClass = '';
                                if($p->status == 0) { $stLabel = 'ĐANG BÁN'; $stClass = 'st-completed'; }
                                elseif($p->status == 2) { $stLabel = 'CHỜ DUYỆT'; $stClass = 'st-pending'; }
                                elseif($p->status == 3) { $stLabel = 'ĐÃ ẨN'; $stClass = 'badge bg-secondary'; }
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= BASE_URL ?>/<?= ltrim($p->image, '/') ?>" class="rounded-3 border shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark text-truncate" style="max-width: 250px;"><?= htmlspecialchars($p->name) ?></div>
                                            <small class="text-muted"><i class="fas fa-folder me-1"></i> <?= htmlspecialchars($p->category_name ?? 'Khác') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($p->seller_name ?? 'User') ?></div>
                                </td>
                                <td class="fw-bold text-danger"><?= number_format($p->price) ?> đ</td>
                                <td><span class="badge-status <?= $stClass ?>"><?= $stLabel ?></span></td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <?php if($p->status == 2): ?>
                                            <button class="btn btn-sm btn-success fw-bold" onclick="confirmProductAction('approve', <?= $p->id ?>)">Duyệt</button>
                                            <button class="btn btn-sm btn-light border" onclick="confirmProductAction('delete', <?= $p->id ?>)">Xóa</button>
                                        <?php endif; ?>
                                        
                                        <?php if($p->status == 0): ?>
                                            <button class="btn btn-sm btn-warning text-dark fw-bold" onclick="confirmProductAction('hide', <?= $p->id ?>)">Ẩn tin</button>
                                        <?php endif; ?>
                                        
                                        <a href="<?= BASE_URL ?>/product/show/<?= $p->id ?>" target="_blank" class="btn btn-sm btn-light border"><i class="fas fa-external-link-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-payout">
            <div class="panel">
                <div class="panel-header" style="background: #fffbeb;">
                    <h3 class="panel-title text-warning-emphasis"><i class="fas fa-coins"></i> Cần giải ngân (Đơn đã nhận)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Mã đơn</th>
                                <th>Người bán (Thụ hưởng)</th>
                                <th>Thực nhận</th>
                                <th>Phí sàn</th>
                                <th class="text-end pe-4">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $foundPayout = false;
                            foreach ($orders as $order): 
                                if($order->status != 'completed') continue;
                                $foundPayout = true;
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary">#<?= $order->id ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($order->seller_phone ?? '---') ?></div>
                                    <small class="text-muted">SDT Momo/Bank</small>
                                </td>
                                <td class="fw-bold text-dark fs-6"><?= number_format($order->seller_receive) ?> đ</td>
                                <td class="text-success fw-bold">+<?= number_format($order->platform_fee) ?> đ</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-warning btn-sm fw-bold shadow-sm px-3 rounded-pill" onclick="confirmPayout(<?= $order->id ?>, <?= $order->seller_receive ?>)">
                                        <i class="fas fa-check me-1"></i> Đã chuyển tiền
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(!$foundPayout): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted fst-italic">Không có giao dịch nào cần xử lý.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-chart">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel h-100">
                        <div class="panel-header">
                            <h3 class="panel-title"><i class="fas fa-chart-bar text-danger"></i> Biểu đồ doanh thu (Phí sàn)</h3>
                        </div>
                        <div class="p-4">
                            <canvas id="revenueChart" style="height: 350px; width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="panel h-100">
                        <div class="panel-header">
                            <h3 class="panel-title"><i class="fas fa-users text-info"></i> Thành viên mới</h3>
                        </div>
                        <div class="p-0">
                            <?php foreach ($recentUsers as $u): ?>
                            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($u->fullname) ?>&background=random" class="rounded-circle" width="40">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($u->fullname) ?></div>
                                    <small class="text-muted"><?= $u->email ?></small>
                                </div>
                                <small class="text-muted"><?= date('d/m', strtotime($u->created_at ?? 'now')) ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-settings">
            <div class="panel">
                <div class="panel-header">
                    <h3 class="panel-title"><i class="fas fa-cogs text-secondary"></i> Cấu hình chung</h3>
                </div>
                
                <div class="settings-grid">
                    <div class="setting-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                <i class="fas fa-维护 fa-wrench"></i>
                            </div>
                            <div class="setting-info">
                                <h5>Bảo trì hệ thống</h5>
                                <p>Tạm đóng web để nâng cấp</p>
                            </div>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="setting-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="setting-info">
                                <h5>Phí sàn mặc định</h5>
                                <p>Hiện tại: <strong>5%</strong></p>
                            </div>
                        </div>
                        <button class="btn btn-light btn-sm border fw-bold">Chỉnh sửa</button>
                    </div>

                    <div class="setting-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="setting-info">
                                <h5>Thông báo Telegram</h5>
                                <p>Gửi tin khi có đơn mới</p>
                            </div>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="setting-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <div class="setting-info">
                                <h5>Dọn dẹp Cache</h5>
                                <p>Xóa file tạm hệ thống</p>
                            </div>
                        </div>
                        <button class="btn btn-outline-danger btn-sm fw-bold">Xóa ngay</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // 1. Chart.js Config
    const rawData = <?= json_encode($revenueData['day']) ?>;
    const labels = rawData.map(item => item.label);
    const dataPoints = rawData.map(item => item.total);
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line', // Đổi sang biểu đồ đường cho đẹp hơn
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (Phí sàn)',
                data: dataPoints,
                backgroundColor: 'rgba(217, 4, 41, 0.1)',
                borderColor: '#d90429',
                borderWidth: 3,
                tension: 0.4, // Đường cong mềm mại
                fill: true
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { legend: { display: false } },
            scales: { y: { grid: { borderDash: [5, 5] }, beginAtZero: true } } 
        }
    });

    // 2. Các hàm xử lý (Giữ nguyên)
    function confirmPayout(orderId, amount) {
        Swal.fire({
            title: 'Đã chuyển tiền?',
            text: `Xác nhận đã chuyển ${new Intl.NumberFormat('vi-VN').format(amount)}đ cho người bán?`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            confirmButtonText: 'Đúng, hoàn tất đơn!'
        }).then((result) => { if (result.isConfirmed) window.location.href = `<?= BASE_URL ?>/product/payoutSeller/${orderId}`; });
    }

    function confirmProductAction(action, id) {
        let url = `<?= BASE_URL ?>/product/admin${action.charAt(0).toUpperCase() + action.slice(1)}Product/${id}`;
        if(action === 'approve') url = `<?= BASE_URL ?>/product/adminApproveProduct/${id}`; 
        
        Swal.fire({
            title: 'Xác nhận hành động?',
            text: "Bạn có chắc chắn muốn thực hiện thao tác này?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2b2d42',
            confirmButtonText: 'Đồng ý'
        }).then((result) => { if (result.isConfirmed) window.location.href = url; });
    }

    // Hoa rơi
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('tet-canvas');
        if(container) {
            setInterval(function() {
                const petal = document.createElement('div');
                const type = Math.random() > 0.5 ? 'mai' : 'dao';
                petal.classList.add('petal', type);
                petal.style.left = Math.random() * 100 + 'vw';
                petal.style.width = petal.style.height = (Math.random() * 10 + 10) + 'px';
                petal.style.animationDuration = (Math.random() * 3 + 4) + 's';
                container.appendChild(petal);
                setTimeout(() => petal.remove(), 7000);
            }, 400);
        }
    });
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>