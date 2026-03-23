<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* 1. BACKGROUND ĐỒNG BỘ ĐẲNG CẤP */
    :root {
        --restore-gold: #ffba00;
        --restore-dark: #121212;
        --restore-card: #1e1e1e;
        --input-bg: #2c2c2c;
    }

    body { background-color: var(--restore-dark); font-family: 'Segoe UI', sans-serif; }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: radial-gradient(circle at 50% 50%, #2a2a2a 0%, #000000 100%);
        position: relative;
        overflow: hidden;
    }

    /* Hiệu ứng hạt bụi vàng bay lơ lửng đồng bộ */
    .particle {
        position: absolute; width: 4px; height: 4px; background: var(--restore-gold);
        border-radius: 50%; animation: floatUp 10s linear infinite; opacity: 0.3;
    }
    @keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 0.8; } 100% { transform: translateY(-100px) scale(1); opacity: 0; } }

    /* 2. LOGO RESTORE NGHỆ THUẬT (ĐỒNG BỘ VỚI ĐĂNG KÝ) */
    .brand-art {
        font-size: 2.5rem;
        font-weight: 900;
        letter-spacing: -1.5px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
    }
    .brand-art span {
        color: var(--restore-gold);
        text-shadow: 0 0 15px rgba(255, 186, 0, 0.5);
    }
    .brand-icon {
        font-size: 1.8rem;
        background: linear-gradient(45deg, #ffba00, #ff8c00);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 0 5px rgba(255, 186, 0, 0.3));
    }

    /* 3. CARD ĐĂNG NHẬP CHIA 2 CỘT */
    .login-card {
        width: 100%;
        max-width: 900px;
        background: var(--restore-card);
        border-radius: 25px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.6);
        display: flex;
        overflow: hidden;
        position: relative;
        z-index: 10;
        border: 1px solid #333;
        animation: zoomIn 0.5s ease-out;
    }

    /* Cột ảnh Shopping */
    .login-image {
        flex: 1;
        background: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2070&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        position: relative;
        display: none; 
    }
    .login-image::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0.6), rgba(30,30,30,1));
    }
    
    .login-quote {
        position: absolute; bottom: 40px; left: 40px; right: 40px; z-index: 2; color: #fff;
    }
    .login-quote h2 { font-weight: 800; color: var(--restore-gold); margin-bottom: 10px; text-transform: uppercase; }
    .login-quote p { font-size: 0.9rem; opacity: 0.8; line-height: 1.6; }

    /* Cột Form */
    .login-form-wrapper {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: var(--restore-card);
    }

    @media (min-width: 768px) { .login-image { display: block; } }

    .brand-subtitle { color: #888; font-size: 0.95rem; margin-bottom: 30px; letter-spacing: 0.5px; }

    /* INPUT STYLES ĐỒNG BỘ */
    .form-group-custom { position: relative; margin-bottom: 20px; }
    .form-control-custom {
        width: 100%;
        padding: 15px 15px 15px 50px;
        background: var(--input-bg);
        border: 1px solid #444;
        border-radius: 12px;
        color: #fff;
        font-size: 1rem;
        transition: 0.3s;
    }
    .form-control-custom:focus {
        background: #333;
        border-color: var(--restore-gold);
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 186, 0, 0.2);
    }
    .input-icon {
        position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
        color: #666; transition: 0.3s; font-size: 1.1rem;
    }
    .form-control-custom:focus + .input-icon { color: var(--restore-gold); }

    /* BUTTON */
    .btn-submit {
        background: linear-gradient(45deg, #ffba00, #ff8c00);
        color: #000; font-weight: 800; border: none; width: 100%;
        padding: 15px; border-radius: 12px; font-size: 1rem;
        text-transform: uppercase; letter-spacing: 1px; transition: 0.3s;
        margin-top: 10px; cursor: pointer;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(255, 186, 0, 0.2); }

    /* LINKS */
    .bottom-links { margin-top: 25px; text-align: center; font-size: 0.9rem; color: #888; }
    .link-gold { color: var(--restore-gold); text-decoration: none; font-weight: 700; transition: 0.2s; }
    .link-gold:hover { text-decoration: underline; color: #ffca2c; }

    /* ALERT LỖI */
    .alert-error {
        background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ff6b6b;
        padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;
        display: flex; align-items: center; gap: 10px;
    }
</style>

<div class="login-container">
    <div class="particle" style="left: 10%; animation-duration: 8s;"></div>
    <div class="particle" style="left: 30%; animation-duration: 12s; width: 6px; height: 6px;"></div>
    <div class="particle" style="left: 70%; animation-duration: 15s;"></div>
    <div class="particle" style="left: 90%; animation-duration: 10s; width: 5px; height: 5px;"></div>

    <div class="login-card animate__animated animate__zoomIn">
        
        <div class="login-image">
            <div class="login-quote">
                <h2>MUA SẮM THÔNG MINH.</h2>
                <p>Khám phá hàng ngàn món đồ cũ chất lượng với giá cực tốt. <br>Tiết kiệm chi phí, nâng tầm cuộc sống.</p>
            </div>
        </div>

        <div class="login-form-wrapper">
            <div class="text-center mb-4">
                <div class="brand-art justify-content-center">
                    <i class="fas fa-shopping-bag brand-icon"></i> RE<span>STORE</span>
                </div>
                <p class="brand-subtitle">Đăng nhập để tiếp tục trải nghiệm dịch vụ</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert-error animate__animated animate__shakeX">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="/PHAMTHANHLONG2280601786/account/checklogin" method="post">
                <div class="form-group-custom">
                    <input type="text" name="username" class="form-control-custom" placeholder="Tên đăng nhập" required>
                    <i class="fas fa-user input-icon"></i>
                </div>

                <div class="form-group-custom">
                    <input type="password" name="password" class="form-control-custom" placeholder="Mật khẩu" required>
                    <i class="fas fa-lock input-icon"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 text-muted small">
                    <label style="cursor: pointer;">
                        <input type="checkbox" style="accent-color: var(--restore-gold);"> Ghi nhớ tôi
                    </label>
                    <a href="#" class="text-muted text-decoration-none hover-white">Quên mật khẩu?</a>
                </div>

                <button type="submit" class="btn-submit">
                    Đăng Nhập Ngay
                </button>
            </form>

            <div class="bottom-links">
                Chưa có tài khoản? <a href="/PHAMTHANHLONG2280601786/account/register" class="link-gold">Đăng ký miễn phí</a>
                <div class="mt-4">
                    <a href="/PHAMTHANHLONG2280601786/product" class="text-muted text-decoration-none small">
                        <i class="fas fa-arrow-left me-1"></i> Quay về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>