<?php 
require_once 'PhamThanhLong/helpers/SessionHelper.php';
SessionHelper::start();
include 'PhamThanhLong/views/shares/header.php'; 

// --- LOGIC PHÂN QUYỀN HIỂN THỊ (Giữ nguyên) ---
$isAdmin = SessionHelper::isAdmin();
$displayName = $_SESSION['fullname'] ?? ($_SESSION['username'] ?? 'Khách');

if ($isAdmin) {
    $badgeColor = 'linear-gradient(45deg, #dc3545, #8E0E00)';
    $iconUser = 'fa-user-shield';
    $roleLabel = 'Quản Trị Viên';
    $message = 'Lưu ý: Phiên làm việc quản trị sẽ kết thúc.<br>Bạn cần đăng nhập lại để truy cập Dashboard.';
    $backLink = BASE_URL . '/product/adminDashboard';
    $backText = 'Quay lại Dashboard';
} else {
    $badgeColor = 'linear-gradient(45deg, #1a1a1a, #444)';
    $iconUser = 'fa-id-badge';
    $roleLabel = $displayName;
    $message = 'Phiên đăng nhập sẽ kết thúc an toàn.<br>Hẹn gặp lại bạn sớm tại <span class="fw-bold text-dark">ReStore</span> nhé!';
    $backLink = BASE_URL . '/product';
    $backText = 'Ở lại mua sắm tiếp';
}
?>

<style>
    :root { --restore-yellow: #ffba00; --restore-dark: #1a1a1a; }
    
    /* --- CẬP NHẬT CSS ĐỂ CĂN GIỮA TUYỆT ĐỐI --- */
    .logout-wrapper {
        position: fixed; /* Chốt vị trí cố định so với màn hình */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 99999; /* Đảm bảo đè lên trên Header/Menu */
        
        /* Hình nền & Hiệu ứng */
        background: linear-gradient(135deg, rgba(10, 10, 20, 0.95), rgba(40, 40, 60, 0.9)), 
                    url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        
        /* Căn giữa nội dung Flexbox */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Hiệu ứng lưới digital */
    .logout-wrapper::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background-image: radial-gradient(rgba(255, 186, 0, 0.15) 1px, transparent 1px);
        background-size: 30px 30px;
        pointer-events: none;
    }

    .logout-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 40px;
        border-radius: 25px;
        width: 90%;
        max-width: 420px; /* Thu gọn chiều rộng một chút cho cân đối */
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        text-align: center;
        position: relative;
        z-index: 2;
        /* Animation xuất hiện */
        animation: floatUp 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes floatUp {
        from { opacity: 0; transform: translateY(30px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .lottie-box { width: 140px; height: 140px; margin: 0 auto 10px; }

    .btn-logout-confirm {
        background: var(--restore-dark); color: var(--restore-yellow);
        border: none; padding: 14px; font-weight: 800; letter-spacing: 1px;
        transition: 0.3s; width: 100%; display: block; text-decoration: none;
        border-radius: 50px;
    }
    .btn-logout-confirm:hover { background: #000; color: #fff; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

    .btn-back {
        background: #fff; color: #555; border: 2px solid #eee;
        padding: 12px; font-weight: 700; transition: 0.3s;
        width: 100%; display: block; text-decoration: none;
        border-radius: 50px;
    }
    .btn-back:hover { background: #f8f9fa; color: #000; border-color: #ccc; }

    .user-tag {
        background: <?= $badgeColor ?>; color: #fff;
        padding: 5px 15px; border-radius: 20px; font-size: 0.85rem;
        display: inline-block; margin-bottom: 15px; font-weight: 700;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }
</style>

<div class="logout-wrapper">
    <div class="logout-card">
        <div class="lottie-box">
            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>
            <dotlottie-player src="https://lottie.host/7e6b0266-9b8e-4a7a-933e-00100a0b78c5/fP5eX6V6Xp.json" background="transparent" speed="1" loop autoplay></dotlottie-player>
        </div>

        <div class="user-tag">
            <i class="fas <?= $iconUser ?> me-2"></i> <?= htmlspecialchars($roleLabel) ?>
        </div>
        
        <h4 class="fw-bold text-dark mb-2">Bạn muốn đăng xuất?</h4>
        
        <p class="text-muted mb-4 px-2 small">
            <?= $message ?>
        </p>

        <div class="d-grid gap-3">
            <form action="<?= BASE_URL ?>/account/logout_final" method="POST" class="m-0">
                <button type="submit" class="btn btn-logout-confirm text-uppercase">
                    Đồng ý thoát <i class="fas fa-sign-out-alt ms-2"></i>
                </button>
            </form>
            
            <a href="<?= $backLink ?>" class="btn btn-back text-uppercase small">
                <?= $backText ?>
            </a>
        </div>
        
        <div class="mt-4 pt-3 border-top opacity-50" style="font-size: 0.75rem; letter-spacing: 1px;">
            SECURE LOGOUT • RESTORE SYSTEM
        </div>
    </div>
</div>