<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    body { background-color: #1a1a1a; color: #fff; }
    .blocked-card {
        background: #222;
        border: 1px solid #333;
        border-radius: 20px;
        box-shadow: 0 0 50px rgba(220, 53, 69, 0.2);
        overflow: hidden;
        position: relative;
    }
    .blocked-header {
        background: linear-gradient(135deg, #8b0000, #dc3545);
        padding: 40px;
        text-align: center;
        border-bottom: 4px solid #ffba00;
    }
    .icon-lock {
        font-size: 5rem;
        color: #fff;
        animation: shake 0.5s infinite;
    }
    @keyframes shake {
        0% { transform: rotate(0deg); }
        25% { transform: rotate(5deg); }
        75% { transform: rotate(-5deg); }
        100% { transform: rotate(0deg); }
    }
    .btn-contact {
        background: #ffba00; color: #000; font-weight: 800;
        border-radius: 50px; padding: 12px 30px; transition: 0.3s;
        text-decoration: none; display: inline-block;
    }
    .btn-contact:hover { background: #fff; color: #000; transform: scale(1.05); }
    
    .reason-box {
        background: rgba(255,255,255,0.05);
        border: 1px dashed #555;
        border-radius: 10px;
        padding: 15px;
        margin: 20px 0;
        color: #aaa;
        font-family: monospace;
    }
</style>

<div class="container py-5" style="height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="col-lg-6">
        <div class="blocked-card animate__animated animate__fadeInDown">
            <div class="blocked-header">
                <i class="fas fa-user-lock icon-lock mb-3"></i>
                <h2 class="fw-bold text-uppercase mb-0">Tài khoản bị vô hiệu hóa</h2>
                <p class="small opacity-75 mt-2">ACCESS DENIED</p>
            </div>
            
            <div class="card-body p-5 text-center">
                <h5 class="text-danger fw-bold mb-3">Rất tiếc! Chúng tôi phải dừng bạn lại.</h5>
                <p class="text-secondary">
                    Tài khoản của bạn đã bị khóa do vi phạm <span class="text-warning">Chính sách cộng đồng</span> của ReStore hoặc có hoạt động đáng ngờ.
                </p>

                <div class="reason-box">
                    Status: <span class="text-danger">BANNED</span><br>
                    Code: #VIOLATION_DETECTED<br>
                    Time: <?= date('H:i d/m/Y') ?>
                </div>

                <p class="text-muted small mb-4">Nếu bạn cho rằng đây là sự nhầm lẫn, vui lòng liên hệ với Admin để khiếu nại.</p>

                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= BASE_URL ?>/account/logout" class="btn btn-outline-light rounded-pill px-4">Đăng xuất</a>
                    <a href="mailto:admin@restore.vn" class="btn-contact">Liên hệ Admin</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>