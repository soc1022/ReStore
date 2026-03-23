<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* 1. CẤU HÌNH MÀU SẮC LUXURY */
    :root {
        --bg-deep: #0f0f13;
        --glass-bg: rgba(255, 255, 255, 0.05);
        --glass-border: rgba(255, 255, 255, 0.1);
        --gold-gradient: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
        --text-glow: 0 0 10px rgba(255, 186, 0, 0.3);
    }

    body {
        background-color: var(--bg-deep);
        /* Hình nền tinh tế */
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(255, 186, 0, 0.05) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(60, 60, 100, 0.1) 0%, transparent 40%);
        color: #ffffff;
        font-family: 'Segoe UI', sans-serif;
    }

    /* 2. CARD KÍNH MỜ (GLASSMORPHISM) */
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    /* 3. INPUT STYLES (SỬA LỖI MÀU ĐEN) */
    .form-label {
        color: #aaa;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .custom-input {
        background: rgba(0, 0, 0, 0.3) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important; /* Chữ màu trắng */
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        background: rgba(0, 0, 0, 0.5) !important;
        border-color: #ffba00 !important;
        box-shadow: 0 0 15px rgba(255, 186, 0, 0.2);
        color: #fff !important;
    }
    
    .custom-input::placeholder { color: rgba(255, 255, 255, 0.3); }
    
    select.custom-input option {
        background-color: #1a1a1a;
        color: #fff;
    }

    /* 4. AVATAR GLOW */
    .avatar-wrapper {
        width: 150px; height: 150px;
        margin: 0 auto;
        position: relative;
        border-radius: 50%;
        padding: 5px;
        background: var(--gold-gradient); /* Viền vàng */
        box-shadow: 0 0 20px rgba(255, 186, 0, 0.4);
    }
    
    .avatar-img {
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--bg-deep);
    }

    .camera-btn {
        position: absolute; bottom: 5px; right: 5px;
        background: #fff; color: #000;
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: transform 0.2s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.5);
    }
    .camera-btn:hover { transform: scale(1.1); }

    /* 5. THẺ NGÂN HÀNG VÀNG RÒNG (LUXURY GOLD CARD) */
    .gold-card {
        background: var(--gold-gradient);
        border-radius: 20px;
        padding: 25px;
        color: #3d2b0f; /* Chữ màu nâu đậm cho dễ đọc trên nền vàng */
        position: relative;
        min-height: 240px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.5), inset 0 0 0 1px rgba(255,255,255,0.4);
        display: flex; flex-direction: column; justify-content: space-between;
    }

    /* Hiệu ứng lấp lánh trên thẻ */
    .gold-card::after {
        content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(125deg, transparent 30%, rgba(255,255,255,0.4) 40%, transparent 50%);
        border-radius: 20px;
        pointer-events: none;
    }

    .chip-icon {
        width: 50px; height: 35px;
        background: linear-gradient(135deg, #e0e0e0, #a0a0a0);
        border-radius: 6px;
        border: 1px solid rgba(0,0,0,0.1);
        position: relative;
        margin-bottom: 20px;
    }
    .chip-icon::before {
        content:''; position: absolute; top: 50%; left: 0; width: 100%; height: 1px; background: rgba(0,0,0,0.2);
    }

    .card-input {
        background: transparent !important;
        border: none !important;
        border-bottom: 1px solid rgba(61, 43, 15, 0.3) !important;
        border-radius: 0 !important;
        color: #3d2b0f !important; /* Màu chữ nâu đậm */
        font-weight: 700;
        padding-left: 0;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        box-shadow: none !important;
    }
    .card-input::placeholder { color: rgba(61, 43, 15, 0.4); }
    .card-input:focus { border-bottom-color: #000 !important; }

    .card-label {
        font-size: 0.65rem; font-weight: 800; letter-spacing: 1px; opacity: 0.7; margin-bottom: 0; text-transform: uppercase;
    }

    /* Nút lưu */
    .btn-save {
        background: var(--gold-gradient);
        border: none;
        color: #3d2b0f;
        font-weight: 900;
        padding: 15px 60px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 10px 30px rgba(191, 149, 63, 0.4);
        transition: transform 0.3s;
    }
    .btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(191, 149, 63, 0.6); }

</style>

<div class="container py-5">
    
    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <h2 class="fw-bold display-5 text-white" style="text-shadow: var(--text-glow);">HỒ SƠ CÁ NHÂN</h2>
        <p class="text-white-50">Quản lý thông tin và tài khoản thanh toán</p>
    </div>

    <?php if(isset($_GET['status'])): ?>
        <div class="alert <?= $_GET['status']=='success' ? 'alert-success' : 'alert-danger' ?> rounded-4 shadow mb-4 text-center">
            <?= $_GET['status']=='success' ? '<i class="fas fa-check-circle me-2"></i> Cập nhật thành công!' : '<i class="fas fa-bug me-2"></i> Có lỗi xảy ra!' ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/account/updateProfile" method="POST" enctype="multipart/form-data">
        <div class="row g-5">
            
            <div class="col-lg-7 animate__animated animate__fadeInLeft">
                <div class="glass-card p-4 p-lg-5 h-100">
                    
                    <div class="text-center mb-5">
                        <div class="avatar-wrapper">
                            <?php 
                                $avatarPath = "https://ui-avatars.com/api/?name=".urlencode($user->fullname ?? 'U')."&background=ffd700&color=000";
                                if (!empty($user->avatar)) {
                                    $avatarPath = (strpos($user->avatar, 'http') === 0) ? $user->avatar : BASE_URL . '/' . ltrim($user->avatar, '/');
                                }
                            ?>
                            <img src="<?= $avatarPath ?>" id="imgPreview" class="avatar-img">
                            <label for="avatarInput" class="camera-btn"><i class="fas fa-camera"></i></label>
                            <input type="file" id="avatarInput" name="avatar" hidden accept="image/*" onchange="previewAvatar(this)">
                            <input type="hidden" name="old_avatar" value="<?= $user->avatar ?? '' ?>">
                        </div>
                        <h4 class="mt-3 fw-bold text-white"><?= htmlspecialchars($user->fullname ?? 'Khách hàng') ?></h4>
                        <span class="badge bg-warning text-dark rounded-pill px-3">@<?= htmlspecialchars($user->username ?? '') ?></span>
                    </div>

                    <h5 class="text-warning mb-4 border-bottom border-secondary pb-2"><i class="fas fa-user me-2"></i>THÔNG TIN CƠ BẢN</h5>
                    <div class="row g-3 mb-5">
                        <div class="col-md-12">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="fullname" class="form-control custom-input" value="<?= htmlspecialchars($user->fullname ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control custom-input" value="<?= htmlspecialchars($user->email ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Điện thoại</label>
                            <input type="text" name="phone" class="form-control custom-input" value="<?= htmlspecialchars($user->phone ?? '') ?>" required>
                        </div>
                    </div>

                    <h5 class="text-warning mb-4 border-bottom border-secondary pb-2"><i class="fas fa-map-marker-alt me-2"></i>ĐỊA CHỈ GIAO HÀNG</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tỉnh / Thành</label>
                            <select id="prov" name="province" class="form-select custom-input">
                                <option value="<?= $user->province ?? '' ?>"><?= $user->province ?? 'Chọn Tỉnh' ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Quận / Huyện</label>
                            <select id="dist" name="district" class="form-select custom-input" disabled>
                                <option value="<?= $user->district ?? '' ?>"><?= $user->district ?? '...' ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phường / Xã</label>
                            <select id="ward" name="ward" class="form-select custom-input" disabled>
                                <option value="<?= $user->ward ?? '' ?>"><?= $user->ward ?? '...' ?></option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Địa chỉ chi tiết</label>
                            <input type="text" name="detail_address" class="form-control custom-input" placeholder="Số nhà, tên đường..." value="<?= htmlspecialchars($user->detail_address ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 animate__animated animate__fadeInRight">
                
                <div class="gold-card mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="chip-icon"></div>
                        <div class="fst-italic fw-bold fs-4" style="font-family: serif;">NAPAS</div>
                    </div>

                    <div class="mt-2">
                        <label class="card-label">Ngân hàng</label>
                        <select name="bank_name" id="bankName" class="form-select card-input ps-0" onchange="updateQR()">
                            <option value="">CHỌN NGÂN HÀNG</option>
                            <option value="VCB" <?= (isset($user->bank_name) && ($user->bank_name == 'VCB' || $user->bank_name == 'Vietcombank')) ? 'selected' : '' ?>>VIETCOMBANK</option>
                            <option value="MB" <?= (isset($user->bank_name) && ($user->bank_name == 'MB' || $user->bank_name == 'MB Bank')) ? 'selected' : '' ?>>MB BANK</option>
                            <option value="TCB" <?= (isset($user->bank_name) && ($user->bank_name == 'TCB' || $user->bank_name == 'Techcombank')) ? 'selected' : '' ?>>TECHCOMBANK</option>
                            <option value="ACB" <?= (isset($user->bank_name) && $user->bank_name == 'ACB') ? 'selected' : '' ?>>ACB</option>
                            <option value="BIDV" <?= (isset($user->bank_name) && $user->bank_name == 'BIDV') ? 'selected' : '' ?>>BIDV</option>
                            <option value="VPB" <?= (isset($user->bank_name) && $user->bank_name == 'VPB') ? 'selected' : '' ?>>VPBANK</option>
                        </select>
                    </div>

                    <div class="mt-3">
                        <label class="card-label">Số tài khoản</label>
                        <input type="text" name="bank_card_number" id="bankCard" class="form-control card-input fs-5" placeholder="0000 0000 0000" value="<?= htmlspecialchars($user->bank_card_number ?? '') ?>" oninput="updateQR()">
                    </div>

                    <div class="mt-3 d-flex justify-content-between align-items-end">
                        <div class="flex-grow-1">
                            <label class="card-label">Chủ thẻ (Không dấu)</label>
                            <input type="text" name="bank_owner" id="bankOwner" class="form-control card-input text-uppercase" placeholder="NGUYEN VAN A" value="<?= htmlspecialchars($user->bank_owner ?? '') ?>" oninput="updateQR()">
                        </div>
                        <button type="button" class="btn btn-dark btn-sm rounded-circle shadow ms-2" style="width: 40px; height: 40px;" data-bs-toggle="modal" data-bs-target="#qrModal">
                            <i class="fas fa-qrcode"></i>
                        </button>
                    </div>
                </div>

                <div class="glass-card p-4">
                    <h5 class="text-white fw-bold mb-3"><i class="fas fa-star text-warning me-2"></i>Tiện ích</h5>
                    
                    <a href="<?= BASE_URL ?>/product/myProducts" class="d-flex align-items-center text-decoration-none text-white p-3 rounded-3 mb-2" style="background: rgba(255,255,255,0.05); transition: 0.3s;" onmouseover="this.style.background='rgba(255,186,0,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="ms-3">
                            <div class="fw-bold">Quản lý tin đăng</div>
                            <div class="small text-white-50">Xem các món đồ bạn đang bán</div>
                        </div>
                        <i class="fas fa-chevron-right ms-auto text-white-50"></i>
                    </a>

                    <a href="<?= BASE_URL ?>/product/tracking" class="d-flex align-items-center text-decoration-none text-white p-3 rounded-3 mb-2" style="background: rgba(255,255,255,0.05); transition: 0.3s;" onmouseover="this.style.background='rgba(255,186,0,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="ms-3">
                            <div class="fw-bold">Quản lý đơn hàng</div>
                            <div class="small text-white-50">Xem lịch sử Mua & Bán</div>
                        </div>
                        <i class="fas fa-chevron-right ms-auto text-white-50"></i>
                    </a>

                    <a href="<?= BASE_URL ?>/account/logout" class="d-flex align-items-center text-decoration-none text-danger p-3 rounded-3 mb-2" style="background: rgba(255,0,0,0.1); transition: 0.3s;" onmouseover="this.style.background='rgba(255,0,0,0.2)'" onmouseout="this.style.background='rgba(255,0,0,0.1)'">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <div class="ms-3">
                            <div class="fw-bold">Đăng xuất</div>
                        </div>
                    </a>
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" class="btn-save w-100">
                        <i class="fas fa-save me-2"></i> LƯU THAY ĐỔI
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4" style="background: #1c1c24;">
            <div class="modal-body text-center p-5">
                <h4 class="text-warning fw-bold mb-4">MÃ QR NHẬN TIỀN</h4>
                <div class="p-3 bg-white rounded-4 d-inline-block">
                    <img id="qrImage" src="" class="img-fluid" alt="VietQR" style="max-width: 250px;">
                </div>
                <p id="qrOwnerName" class="text-white mt-4 mb-0 fw-bold text-uppercase fs-5">CHƯA CÓ TÊN</p>
                <p class="text-white-50 small mt-1">Quét mã này để chuyển tiền cho bạn</p>
                <button type="button" class="btn btn-outline-light rounded-pill px-4 mt-3" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. API ĐỊA CHÍNH
    const host = "https://provinces.open-api.vn/api/";
    
    var fetchProvinces = () => {
        fetch(host + "?depth=1").then(res => res.json()).then(data => {
            let currentProv = "<?= $user->province ?? '' ?>";
            let html = `<option value="${currentProv}">${currentProv || 'Chọn Tỉnh'}</option>`;
            data.sort((a,b) => a.name.localeCompare(b.name)).forEach(item => {
                html += `<option value="${item.name}" data-code="${item.code}">${item.name}</option>`;
            });
            document.getElementById('prov').innerHTML = html;
        });
    }

    document.getElementById('prov').addEventListener('change', function() {
        let selectedOption = this.options[this.selectedIndex];
        let code = selectedOption.getAttribute('data-code');
        let dist = document.getElementById('dist');
        dist.innerHTML = '<option value="">Chọn Quận/Huyện</option>'; dist.disabled = true;
        document.getElementById('ward').innerHTML = '<option value="">Chọn Phường/Xã</option>'; document.getElementById('ward').disabled = true;

        if(code) {
            fetch(host + "p/" + code + "?depth=2").then(res => res.json()).then(data => {
                data.districts.forEach(item => { dist.innerHTML += `<option value="${item.name}" data-code="${item.code}">${item.name}</option>`; });
                dist.disabled = false;
            });
        }
    });

    document.getElementById('dist').addEventListener('change', function() {
        let selectedOption = this.options[this.selectedIndex];
        let code = selectedOption.getAttribute('data-code');
        let ward = document.getElementById('ward');
        ward.innerHTML = '<option value="">Chọn Phường/Xã</option>'; ward.disabled = true;
        if(code) {
            fetch(host + "d/" + code + "?depth=2").then(res => res.json()).then(data => {
                data.wards.forEach(item => { ward.innerHTML += `<option value="${item.name}">${item.name}</option>`; });
                ward.disabled = false;
            });
        }
    });

    // 2. PREVIEW AVATAR
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { document.getElementById('imgPreview').src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // 3. LOGIC CẬP NHẬT QR
    function updateQR() {
        let bankName = document.getElementById('bankName').value;
        let bankCard = document.getElementById('bankCard').value;
        let bankOwner = document.getElementById('bankOwner').value;

        document.getElementById('qrOwnerName').innerText = bankOwner ? bankOwner.toUpperCase() : 'CHƯA CÓ TÊN';

        if(bankName && bankCard) {
            let qrUrl = `https://img.vietqr.io/image/${bankName}-${bankCard}-compact2.jpg?amount=0&addInfo=Thanh+toan&accountName=${encodeURIComponent(bankOwner)}`;
            document.getElementById('qrImage').src = qrUrl;
        } else {
            document.getElementById('qrImage').src = "https://via.placeholder.com/250x250/cccccc/000000?text=NHAP+THONG+TIN";
        }
    }

    window.onload = () => {
        fetchProvinces();
        updateQR(); 
    };
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>