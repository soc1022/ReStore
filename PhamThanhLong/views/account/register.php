<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* 1. NỀN TỐI ĐỒNG BỘ ĐẲNG CẤP */
    :root {
        --restore-gold: #ffba00;
        --restore-dark: #121212;
        --restore-card: #1e1e1e;
        --input-bg: #2c2c2c;
    }

    body { background-color: var(--restore-dark); font-family: 'Segoe UI', sans-serif; }

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: radial-gradient(circle at 50% 50%, #2a2a2a 0%, #000000 100%);
        position: relative;
        overflow: hidden;
    }

    /* Hạt bụi vàng bay lơ lửng */
    .particle {
        position: absolute; width: 4px; height: 4px; background: var(--restore-gold);
        border-radius: 50%; animation: floatUp 10s linear infinite; opacity: 0.3;
    }
    @keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 0.8; } 100% { transform: translateY(-100px) scale(1); opacity: 0; } }

    /* 2. LOGO RESTORE NGHỆ THUẬT */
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

    /* 3. CARD ĐĂNG KÝ CHIA 2 CỘT */
    .register-card {
        width: 100%;
        max-width: 950px;
        background: var(--restore-card);
        border-radius: 25px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.6);
        display: flex;
        overflow: hidden;
        position: relative;
        z-index: 10;
        border: 1px solid #333;
        animation: fadeInUp 0.8s ease-out;
    }

    /* Cột ảnh Shopping */
    .register-image {
        flex: 1;
        background: url('https://images.unsplash.com/photo-1472851294608-062f824d29cc?q=80&w=2070&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        position: relative;
        display: none; 
    }
    .register-image::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(30,30,30,1));
    }
    
    .register-quote {
        position: absolute; bottom: 50px; left: 40px; right: 40px; z-index: 2; color: #fff;
    }
    .register-quote h2 { font-weight: 800; color: var(--restore-gold); margin-bottom: 15px; text-transform: uppercase; }
    .register-quote p { font-size: 0.95rem; opacity: 0.8; line-height: 1.6; font-style: italic; }

    /* Cột Form */
    .register-form-wrapper {
        flex: 1.2;
        padding: 45px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: var(--restore-card);
    }

    @media (min-width: 768px) { .register-image { display: block; } }

    .brand-subtitle { color: #888; font-size: 0.9rem; margin-bottom: 30px; letter-spacing: 0.5px; }

    /* INPUT STYLES */
    .form-group-custom { position: relative; margin-bottom: 18px; }
    .form-control-custom {
        width: 100%;
        padding: 14px 15px 14px 50px;
        background: var(--input-bg);
        border: 1px solid #444;
        border-radius: 12px;
        color: #fff;
        font-size: 0.95rem;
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
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(255, 186, 0, 0.3); }

    /* LINKS & ERRORS */
    .bottom-links { margin-top: 25px; text-align: center; font-size: 0.9rem; color: #888; }
    .link-gold { color: var(--restore-gold); text-decoration: none; font-weight: 700; }
    .link-gold:hover { text-decoration: underline; }
    
    .alert-error {
        background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ff6b6b;
        padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem;
    }
    .validation-msg { font-size: 0.75rem; color: #ff6b6b; margin-top: 5px; margin-left: 10px; display: none; font-weight: 600; }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="register-container">
    <div class="particle" style="left: 10%; animation-duration: 8s;"></div>
    <div class="particle" style="left: 45%; animation-duration: 12s; width: 6px; height: 6px;"></div>
    <div class="particle" style="left: 80%; animation-duration: 15s;"></div>

    <div class="register-card">
        
        <div class="register-image">
            <div class="register-quote">
                <h2>Gia nhập ReStore.</h2>
                <p>"Bắt đầu hành trình mua sắm thông minh, tiết kiệm chi phí và cùng nhau bảo vệ môi trường bằng cách tái sử dụng món đồ cũ."</p>
            </div>
        </div>

        <div class="register-form-wrapper">
            <div class="brand-art">
                <i class="fas fa-shopping-bag brand-icon"></i> RE<span>STORE</span>
            </div>
            <p class="brand-subtitle">Tạo tài khoản để trải nghiệm ngay dịch vụ của chúng tôi</p>

            <?php if (isset($errors) && !empty($errors)): ?>
                <div class="alert-error animate__animated animate__shakeX">
                    <ul class="mb-0 small fw-bold list-unstyled">
                        <?php foreach ($errors as $err): ?>
                            <li><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/PHAMTHANHLONG2280601786/account/saveregister" method="POST" id="registerForm">
                
                <div class="form-group-custom">
                    <input type="text" name="username" class="form-control-custom" id="uName" placeholder="Tên đăng nhập" required minlength="4">
                    <i class="fas fa-user-tag input-icon"></i>
                </div>

                <div class="form-group-custom">
                    <input type="text" name="fullname" class="form-control-custom" id="contactInfo" placeholder="Email hoặc Số điện thoại" required>
                    <i class="fas fa-envelope-open-text input-icon"></i>
                </div>

                <div class="form-group-custom">
                    <input type="password" name="password" class="form-control-custom" id="pass" placeholder="Mật khẩu (Tối thiểu 6 ký tự)" required minlength="6">
                    <i class="fas fa-key input-icon"></i>
                    <div class="validation-msg" id="passMsg">Mật khẩu quá ngắn!</div>
                </div>

                <div class="form-group-custom">
                    <input type="password" name="confirmpassword" class="form-control-custom" id="cPass" placeholder="Xác nhận lại mật khẩu" required minlength="6">
                    <i class="fas fa-shield-alt input-icon"></i>
                    <div class="validation-msg" id="cPassMsg">Mật khẩu không khớp!</div>
                </div>

                <input type="hidden" name="role" value="user">

                <button type="submit" class="btn-submit">
                    Đăng Ký Tài Khoản
                </button>
            </form>

            <div class="bottom-links">
                Đã là thành viên? <a href="/PHAMTHANHLONG2280601786/account/login" class="link-gold">Đăng nhập ngay</a>
                <div class="mt-4">
                    <a href="/PHAMTHANHLONG2280601786/product" class="text-muted text-decoration-none small">
                        <i class="fas fa-chevron-left me-1"></i> TRỞ VỀ TRANG CHỦ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // [GIỮ NGUYÊN LOGIC] Script kiểm tra mật khẩu
    const passInput = document.getElementById('pass');
    const cPassInput = document.getElementById('cPass');
    const passMsg = document.getElementById('passMsg');
    const cPassMsg = document.getElementById('cPassMsg');

    passInput.addEventListener('input', function() {
        if (this.value.length > 0 && this.value.length < 6) {
            passMsg.style.display = 'block';
            this.style.borderColor = '#ff6b6b';
        } else {
            passMsg.style.display = 'none';
            this.style.borderColor = '#444';
        }
        if (cPassInput.value.length > 0) checkMatch();
    });

    cPassInput.addEventListener('input', checkMatch);

    function checkMatch() {
        if (cPassInput.value !== passInput.value) {
            cPassMsg.style.display = 'block';
            cPassInput.style.borderColor = '#ff6b6b';
        } else {
            cPassMsg.style.display = 'none';
            cPassInput.style.borderColor = '#444';
        }
    }
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>