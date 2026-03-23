<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* 1. Reset nền & Font */
    body { background-color: #f3f4f6 !important; font-family: 'Segoe UI', sans-serif; }

    .premium-settings-wrapper {
        max-width: 1200px; margin: 0 auto; padding-bottom: 120px; /* Tăng padding để không bị thanh save che nội dung cuối */
    }

    /* 2. Tiêu đề trang */
    .page-header-title {
        font-size: 24px; font-weight: 800; color: #111; margin-bottom: 5px; display: flex; align-items: center; gap: 10px;
    }
    
    /* 3. Card Style (Khối nội dung) */
    .setting-card {
        background: #fff; border-radius: 16px; border: 1px solid #e5e7eb;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); height: 100%; overflow: hidden;
        transition: transform 0.2s;
    }
    .setting-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }

    .card-head {
        padding: 20px 25px; border-bottom: 1px solid #f3f4f6;
        display: flex; align-items: center; gap: 12px; background: #fff;
    }
    
    /* Icons màu sắc */
    .icon-box {
        width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .icon-blue { background: #eff6ff; color: #3b82f6; }
    .icon-orange { background: #fff7ed; color: #f97316; }
    
    .card-title-text { font-size: 16px; font-weight: 700; color: #1f2937; margin: 0; }
    .card-body-custom { padding: 25px; }

    /* 4. Form Input Style */
    .form-group-custom { margin-bottom: 20px; }
    .label-custom { font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px; }
    
    .input-box {
        width: 100%; padding: 12px 15px; border: 1px solid #e5e7eb; border-radius: 8px;
        font-size: 14px; font-weight: 500; color: #111; transition: 0.2s; background: #f9fafb;
    }
    .input-box:focus { border-color: #d90429; background: #fff; outline: none; box-shadow: 0 0 0 3px rgba(217, 4, 41, 0.1); }

    .input-group-premium { display: flex; align-items: stretch; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; }
    .input-group-premium .input-box { border: none; border-radius: 0; }
    .input-group-premium .input-text { background: #fff; padding: 0 15px; display: flex; align-items: center; font-weight: bold; color: #d90429; }

    /* 5. Toggle Switch */
    .switch-wrapper {
        display: flex; align-items: center; justify-content: space-between;
        padding: 15px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff;
    }
    .toggle-switch { position: relative; display: inline-block; width: 50px; height: 26px; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .4s; border-radius: 34px; }
    .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
    input:checked + .slider { background-color: #d90429; }
    input:checked + .slider:before { transform: translateX(24px); }

    /* 6. Fix Thanh Save cố định hiện lên trên cùng */
    .bottom-bar {
        position: fixed; bottom: 0; left: 0; right: 0; 
        background: #fff; padding: 15px 40px;
        border-top: 1px solid #e5e7eb; 
        display: flex; justify-content: flex-end; align-items: center;
        z-index: 10001; /* Đảm bảo cao hơn sidebar và header */
        box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
    }

    /* Đảm bảo căn lề trái nếu có Sidebar trên Desktop */
    @media(min-width: 769px) {
        .bottom-bar { padding-left: 300px; } 
    }
    
    @media(max-width: 768px) { 
        .bottom-bar { padding-left: 20px; justify-content: center; } 
    }

    .btn-save-red {
        background-color: #b91c1c; color: #fff; font-weight: 700; padding: 12px 35px;
        border-radius: 50px; border: none; font-size: 14px; display: flex; align-items: center; gap: 8px;
        transition: 0.3s; box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
        cursor: pointer;
    }
    .btn-save-red:hover { background-color: #dc2626; transform: translateY(-2px); }
</style>

<div class="container-fluid pt-4 premium-settings-wrapper animate__animated animate__fadeIn" style="margin-top: 80px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-header-title"><i class="fas fa-cogs text-secondary"></i> Cài Đặt Hệ Thống</h1>
            <p class="text-muted m-0 small">Quản lý thông tin hiển thị và cấu hình vận hành website</p>
        </div>
        <a href="<?= BASE_URL ?>/product/adminDashboard" class="btn btn-white border fw-bold text-dark rounded-pill px-4 shadow-sm" style="background: #fff;">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <?php if(isset($_SESSION['sys_msg'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center mb-4 bg-white text-success fw-bold">
            <i class="fas fa-check-circle fs-4 me-3"></i> <?= $_SESSION['sys_msg']; unset($_SESSION['sys_msg']); ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/product/saveSettings" method="POST">
        <div class="row g-4">
            
            <div class="col-lg-6">
                <div class="setting-card">
                    <div class="card-head">
                        <div class="icon-box icon-blue"><i class="fas fa-globe"></i></div>
                        <h3 class="card-title-text">Thông tin Website</h3>
                    </div>
                    <div class="card-body-custom">
                        <div class="form-group-custom">
                            <label class="label-custom">Tên Website hiển thị</label>
                            <input type="text" name="site_name" class="input-box" value="Restore - Đồ Cũ Giá Tốt" placeholder="Nhập tên web...">
                        </div>
                        <div class="form-group-custom">
                            <label class="label-custom">Email liên hệ (Admin)</label>
                            <input type="email" name="site_email" class="input-box" value="admin@restore.com">
                        </div>
                        <div class="form-group-custom mb-0">
                            <label class="label-custom">Số điện thoại Hotline</label>
                            <input type="text" name="site_phone" class="input-box" value="+84 1712 2004">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="setting-card">
                    <div class="card-head">
                        <div class="icon-box icon-orange"><i class="fas fa-sliders-h"></i></div>
                        <h3 class="card-title-text">Cấu hình Vận hành</h3>
                    </div>
                    <div class="card-body-custom">
                        <div class="form-group-custom">
                            <label class="label-custom">Phí sàn mặc định (Doanh thu)</label>
                            <div class="input-group-premium">
                                <span class="input-text">%</span>
                                <input type="number" name="platform_fee" class="input-box text-danger fw-bold fs-5" value="5">
                            </div>
                            <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Phí này sẽ được tự động trừ vào người bán khi đơn hàng hoàn tất.</small>
                        </div>

                        <hr style="border-color: #f3f4f6; margin: 25px 0;">

                        <div class="form-group-custom mb-0">
                            <label class="label-custom mb-3">Trạng thái hệ thống</label>
                            <div class="switch-wrapper">
                                <div>
                                    <div class="fw-bold text-dark"><i class="fas fa-tools text-danger me-2"></i>Chế độ Bảo trì</div>
                                    <small class="text-muted" style="font-size: 12px;">Khi bật, chỉ Admin mới truy cập được web.</small>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="maintenance_mode" id="maintenanceMode">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="bottom-bar">
            <div class="me-auto text-muted small d-none d-md-block">
                <i class="fas fa-history me-1"></i> Cập nhật lúc: <span class="fw-bold text-dark"><?= date('H:i d/m/Y') ?></span>
            </div>
            <button type="submit" class="btn-save-red">
                <i class="fas fa-save"></i> LƯU CẤU HÌNH
            </button>
        </div>
    </form>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>