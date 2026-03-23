<?php include 'PhamThanhLong/views/shares/header.php'; ?>
<?php 
    // [NEW] Kết nối Model để lấy thông tin User (Địa chỉ profile)
    require_once 'PhamThanhLong/models/AccountModel.php';
    $db = (new Database())->getConnection();
    $accModel = new AccountModel($db);
    $currentUser = $accModel->getAccountById(SessionHelper::getUserId());

    // Tính toán giỏ hàng
    $total = 0; 
    if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item) { 
            $total += (float)$item['price'] * (int)$item['quantity']; 
        }
    }

    $bank_id = "BIDV"; 
    $account_no = "1361949284"; 
    $account_name = "SAN TMDT RESTORE"; 
    $seller_location = $seller_location ?? 'Hồ Chí Minh'; 

    // DANH SÁCH 63 TỈNH THÀNH
    $provinces = [
        "Hồ Chí Minh", "Hà Nội", "Đà Nẵng", "Cần Thơ", "Hải Phòng",
        "An Giang", "Bà Rịa - Vũng Tàu", "Bắc Giang", "Bắc Kạn", "Bạc Liêu", "Bắc Ninh", "Bến Tre",
        "Bình Định", "Bình Dương", "Bình Phước", "Bình Thuận", "Cà Mau", "Cao Bằng", "Đắk Lắk", "Đắk Nông",
        "Điện Biên", "Đồng Nai", "Đồng Tháp", "Gia Lai", "Hà Giang", "Hà Nam", "Hà Tĩnh", "Hải Dương",
        "Hậu Giang", "Hòa Bình", "Hưng Yên", "Khánh Hòa", "Kiên Giang", "Kon Tum", "Lai Châu", "Lâm Đồng",
        "Lạng Sơn", "Lào Cai", "Long An", "Nam Định", "Nghệ An", "Ninh Bình", "Ninh Thuận", "Phú Thọ",
        "Phú Yên", "Quảng Bình", "Quảng Nam", "Quảng Ngãi", "Quảng Ninh", "Quảng Trị", "Sóc Trăng",
        "Sơn La", "Tây Ninh", "Thái Bình", "Thái Nguyên", "Thanh Hóa", "Thừa Thiên Huế", "Tiền Giang",
        "Trà Vinh", "Tuyên Quang", "Vĩnh Long", "Vĩnh Phúc", "Yên Bái"
    ];
    sort($provinces); 
?>

<style>
    /* --- TET LUXURY THEME --- */
    :root { 
        --tet-red: #d90429; 
        --tet-dark-red: #8d0801;
        --tet-gold: #ffd700; 
        --bg-tet: #f8f9fa;
    }
    
    body { background-color: var(--bg-tet); }
    
    /* Hiệu ứng rơi */
    #tet-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 99; }
    .petal { position: absolute; width: 15px; height: 15px; opacity: 0.8; animation: fall linear infinite; }
    .petal.mai { background: #ffd700; border-radius: 50% 0 50% 50%; box-shadow: 0 0 5px #ffeb3b; }
    .petal.dao { background: #ffb6c1; border-radius: 0 50% 50% 50%; box-shadow: 0 0 5px #ff69b4; }
    @keyframes fall { 0% { transform: translateY(-10vh) translateX(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(100vh) translateX(100px) rotate(360deg); opacity: 0; } }

    /* Card Layout */
    .checkout-card { border-radius: 20px; border: none; overflow: hidden; background: #fff; box-shadow: 0 15px 40px rgba(217, 4, 41, 0.1); }
    .checkout-header { 
        background: linear-gradient(135deg, var(--tet-dark-red), var(--tet-red)); 
        color: var(--tet-gold); padding: 35px; border-bottom: 4px solid var(--tet-gold); 
        position: relative; overflow: hidden;
    }
    .checkout-header::after {
        content: "Chúc Mừng Năm Mới"; position: absolute; bottom: 5px; right: 20px;
        font-size: 3rem; font-weight: 900; color: rgba(255,255,255,0.05); font-family: serif;
    }

    .section-title { 
        font-size: 0.9rem; font-weight: 800; letter-spacing: 1px; color: var(--tet-dark-red); 
        border-left: 5px solid var(--tet-red); padding-left: 15px; margin: 25px 0 15px; text-transform: uppercase; 
    }
    
    /* Form Elements */
    .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #ddd; }
    .form-control:focus, .form-select:focus { border-color: var(--tet-red); box-shadow: 0 0 0 3px rgba(217, 4, 41, 0.1); }

    /* Address Card */
    .address-item { cursor: pointer; border: 2px solid #f0f0f0; border-radius: 16px; transition: 0.3s; position: relative; background: #fff; }
    .address-item:hover { border-color: var(--tet-gold); background: #fffdf0; transform: translateY(-2px); }
    .address-item.active { border-color: var(--tet-red); background: #fff5f5; }
    .address-item.active::after { content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; top: 15px; right: 15px; color: var(--tet-red); font-size: 1.2rem; }

    /* Payment */
    .payment-label { display: flex; align-items: center; padding: 18px; border: 2px solid #f0f0f0; border-radius: 16px; cursor: pointer; transition: 0.3s; width: 100%; background: #fff; }
    .payment-check:checked + .payment-label { border-color: var(--tet-gold); background: #fffdf0; box-shadow: 0 5px 15px rgba(255, 215, 0, 0.2); }
    
    /* Summary */
    .summary-box { background: #fff; border: 1px solid #eee; border-radius: 20px; padding: 25px; position: sticky; top: 20px; border-top: 5px solid var(--tet-red); }
    .summary-total { border-top: 2px dashed #ddd; margin-top: 15px; padding-top: 15px; display: flex; justify-content: space-between; align-items: center; font-weight: 900; font-size: 1.4rem; color: var(--tet-red); }
    
    .btn-checkout { 
        background: linear-gradient(45deg, var(--tet-red), #ff4d4d); 
        color: #fff; border: none; border-radius: 50px; padding: 18px; font-weight: 900; transition: 0.3s; letter-spacing: 1px; 
    }
    .btn-checkout:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(217, 4, 41, 0.4); color: var(--tet-gold); }
    
    .qr-container { background: #fff; border: 2px dashed #ccc; border-radius: 20px; padding: 20px; margin-top: 15px; display: none; }
</style>

<div id="tet-canvas"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            
            <div class="card checkout-card shadow-lg animate__animated animate__fadeInUp">
                <div class="checkout-header text-center">
                    <h2 class="fw-bold mb-1 text-uppercase"><i class="fas fa-coins me-2"></i>RƯỚC LỘC ĐẦU NĂM</h2>
                    <p class="small mb-0 opacity-75 fw-bold text-uppercase ls-2">Thanh toán an toàn - Giao hàng xuyên Tết</p>
                </div>

                <form action="<?= BASE_URL ?>/product/processCheckout" method="POST" id="checkoutForm">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-5">
                            
                            <div class="col-lg-7">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="section-title m-0">1. Địa chỉ nhận hàng</div>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddAddress">
                                        <i class="fas fa-plus me-1"></i> Thêm địa chỉ mới
                                    </button>
                                </div>
                                
                                <div class="row g-3 mt-2" id="address-list">
                                    <?php 
                                        $hasAnyAddress = false;

                                        // 1. HIỂN THỊ ĐỊA CHỈ LƯU RIÊNG (NẾU CÓ)
                                        if(!empty($saved_addresses)): 
                                            foreach($saved_addresses as $addr): 
                                                $hasAnyAddress = true;
                                    ?>
                                            <div class="col-12">
                                                <div class="address-item p-4 <?= $addr->is_default ? 'active' : '' ?>" 
                                                     onclick="selectAddress(this, '<?= htmlspecialchars($addr->province) ?>', '<?= htmlspecialchars($addr->fullname) ?>', '<?= htmlspecialchars($addr->phone) ?>', '<?= htmlspecialchars($addr->detail_address) ?>')">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <span class="fw-bold text-dark fs-5 me-2"><?= htmlspecialchars($addr->fullname) ?></span>
                                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($addr->phone) ?></span>
                                                        <span class="badge bg-info text-white ms-2" style="font-size: 0.7rem;">Đã lưu</span>
                                                    </div>
                                                    <div class="text-secondary">
                                                        <?= htmlspecialchars($addr->detail_address) ?>, <strong class="text-danger"><?= htmlspecialchars($addr->province) ?></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php 
                                        // 2. HIỂN THỊ ĐỊA CHỈ TỪ HỒ SƠ (PROFILE) - LUÔN HIỂN THỊ NẾU CÓ
                                        $proName = $currentUser->fullname ?? $_SESSION['username'];
                                        $proPhone = $currentUser->phone ?? '';
                                        
                                        // Sử dụng 'detail_address' thay vì 'address' để khớp với AccountModel
                                        $proDetail = $currentUser->detail_address ?? $currentUser->address ?? '';
                                        $proProvince = $currentUser->province ?? '';
                                        
                                        // Xây dựng chuỗi hiển thị
                                        $fullProfileAddr = trim($proDetail);
                                        if(!empty($proProvince) && !empty($fullProfileAddr) && strpos($fullProfileAddr, $proProvince) === false) {
                                             $fullProfileAddr .= ', ' . $proProvince;
                                        }

                                        // Nếu hồ sơ có thông tin, hiển thị nó ra
                                        if (!empty($fullProfileAddr)):
                                            $hasAnyAddress = true;
                                            // Nếu chưa có địa chỉ riêng nào, thì active cái này
                                            $isActive = empty($saved_addresses) ? 'active' : ''; 
                                    ?>
                                        <div class="col-12">
                                            <div class="address-item p-4 <?= $isActive ?>" 
                                                 onclick="selectAddress(this, '<?= htmlspecialchars($proProvince) ?>', '<?= htmlspecialchars($proName) ?>', '<?= htmlspecialchars($proPhone) ?>', '<?= htmlspecialchars($fullProfileAddr) ?>')">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="fw-bold text-dark fs-5 me-2"><?= htmlspecialchars($proName) ?></span>
                                                    <span class="badge bg-warning text-dark border"><i class="fas fa-user-circle"></i> Hồ sơ</span>
                                                </div>
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-phone-alt text-muted me-2 small"></i> <?= !empty($proPhone) ? htmlspecialchars($proPhone) : '<span class="text-danger">Thiếu SĐT</span>' ?>
                                                </div>
                                                <div class="text-secondary border-top pt-2 mt-2">
                                                    <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($fullProfileAddr) ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!$hasAnyAddress): ?>
                                        <div class="col-12">
                                            <div class="alert alert-warning border-0 rounded-4 text-center py-4 bg-opacity-10 bg-warning">
                                                <i class="fas fa-map-marked-alt fa-2x mb-2 text-warning"></i><br>
                                                <span class="fw-bold">Chưa có thông tin giao hàng!</span><br>
                                                Vui lòng cập nhật Hồ sơ hoặc Thêm địa chỉ mới.
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <input type="hidden" name="name" id="post_name" value="">
                                <input type="hidden" name="phone" id="post_phone" value="">
                                <input type="hidden" name="address" id="post_address" value="">

                                <div class="section-title mt-5">2. Phương thức thanh toán</div>
                                <div class="payment-methods">
                                    <input type="radio" name="payment_method" id="pay_cash" value="Tiền mặt" class="payment-check d-none" checked onchange="toggleQR()">
                                    <label class="payment-label mb-3" for="pay_cash">
                                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3 text-success">
                                            <i class="fas fa-truck fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">Thanh toán khi nhận hàng (COD)</div>
                                            <div class="small text-muted">Kiểm tra hàng rồi mới trả tiền</div>
                                        </div>
                                    </label>

                                    <input type="radio" name="payment_method" id="pay_bank" value="Chuyển khoản" class="payment-check d-none" onchange="toggleQR()">
                                    <label class="payment-label" for="pay_bank">
                                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                                            <i class="fas fa-qrcode fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">Chuyển khoản / VietQR (Đảm bảo)</div>
                                            <div class="small text-muted">Sàn giữ tiền an toàn 100%</div>
                                        </div>
                                    </label>
                                </div>

                                <div id="qr_section" class="qr-container text-center animate__animated animate__fadeIn">
                                    <h6 class="fw-bold text-danger mb-3">QUÉT MÃ LÌ XÌ SHOP NGAY</h6>
                                    <img src="" id="qr_img" class="img-fluid rounded-4 mb-3 border shadow-sm" style="max-width: 250px;">
                                    <div class="alert alert-info border-0 rounded-pill py-2 px-4 d-inline-block small">
                                        <i class="fas fa-shield-alt me-1"></i> Giao dịch được bảo vệ bởi ReStore
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="summary-box shadow-sm">
                                    <div class="section-title mt-0 border-0 ps-0 mb-3">3. Chi tiết hóa đơn</div>
                                    
                                    <div class="input-group mb-4">
                                        <input type="text" id="voucher_code" class="form-control rounded-start-pill ps-4 bg-light" placeholder="Nhập: TETHOMNAY (-20k)">
                                        <button class="btn btn-dark rounded-end-pill px-4 fw-bold" type="button" onclick="applyVoucher()">DÙNG</button>
                                    </div>

                                    <div class="summary-item">
                                        <span>Tiền hàng (<?= count($_SESSION['cart']) ?> món):</span>
                                        <span class="fw-bold"><?= number_format($total, 0, ',', '.') ?>đ</span>
                                    </div>
                                    <div class="summary-item">
                                        <span>Phí vận chuyển:</span>
                                        <span id="ship_fee_display" class="fw-bold text-dark">0đ</span>
                                    </div>
                                    <div class="summary-item text-success">
                                        <span>Lì xì Voucher:</span>
                                        <span id="voucher_display">-0đ</span>
                                    </div>
                                    
                                    <div class="summary-total">
                                        <span>TỔNG CỘNG:</span>
                                        <span id="final_total"><?= number_format($total, 0, ',', '.') ?>đ</span>
                                    </div>

                                    <div class="mt-4 pt-3 border-top small bg-light p-3 rounded-3">
                                        <div class="text-muted fw-bold mb-2 text-uppercase" style="font-size: 0.7rem;">Phân bổ dòng tiền (Minh bạch):</div>
                                        <div class="d-flex justify-content-between opacity-75 mb-1">
                                            <span>Phí dịch vụ sàn (5%):</span>
                                            <span><?= number_format($total * 0.05, 0, ',', '.') ?>đ</span>
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold text-success">
                                            <span>Người bán thực nhận:</span>
                                            <span><?= number_format($total * 0.95, 0, ',', '.') ?>đ</span>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="shipping_fee" id="hidden_ship_fee" value="0">
                                <input type="hidden" name="voucher_discount" id="hidden_voucher" value="0">
                                <input type="hidden" name="seller_province" id="seller_province" value="<?= $seller_location ?>">
                                
                                <button type="submit" class="btn btn-checkout w-100 mt-4 shadow-lg">
                                    CHỐT ĐƠN NGAY <i class="fas fa-check-circle ms-2"></i>
                                </button>
                                
                                <div class="text-center mt-3 small text-muted">
                                    <i class="fas fa-lock me-1"></i> Thông tin thanh toán được mã hóa 256-bit
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAddAddress" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-header border-0 pb-0 bg-danger text-white rounded-top-4 p-3">
                <h5 class="modal-title fw-bold ms-2"><i class="fas fa-map-marked-alt me-2"></i>Thêm địa chỉ mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="addAddressForm">
                    <div class="form-floating mb-3">
                        <input type="text" id="new_name" class="form-control rounded-3" placeholder="Họ tên">
                        <label>Họ và tên người nhận</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="new_phone" class="form-control rounded-3" placeholder="SĐT">
                        <label>Số điện thoại</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select id="new_province" class="form-select rounded-3">
                            <option value="">-- Chọn Tỉnh / Thành phố --</option>
                            <?php foreach($provinces as $p): ?>
                                <option value="<?= $p ?>"><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label>Tỉnh / Thành phố</label>
                    </div>
                    <div class="form-floating mb-4">
                        <textarea id="new_detail" class="form-control rounded-3" placeholder="Chi tiết" style="height: 100px"></textarea>
                        <label>Địa chỉ chi tiết (Số nhà, Đường, Phường...)</label>
                    </div>
                    <button type="button" class="btn btn-danger w-100 rounded-pill py-3 fw-bold" onclick="saveNewAddress()">
                        LƯU ĐỊA CHỈ <i class="fas fa-save ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// --- LOGIC JAVASCRIPT ---
let currentSubtotal = <?= $total ?>;
let shipFee = 0;
let voucherDiscount = 0;
const sellerProvince = '<?= $seller_location ?>'; 

// 1. Chọn địa chỉ & Tính ship
function selectAddress(element, buyerProvince, name, phone, detail) {
    document.querySelectorAll('.address-item').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    
    document.getElementById('post_name').value = name;
    document.getElementById('post_phone').value = phone;
    document.getElementById('post_address').value = detail;

    // Logic ship: Nếu tên tỉnh người mua có chứa trong tỉnh người bán (hoặc ngược lại) thì 15k, khác thì 35k
    // Fix cho trường hợp địa chỉ profile là chuỗi dài
    shipFee = (sellerProvince.includes(buyerProvince) || buyerProvince.includes(sellerProvince)) ? 15000 : 35000;
    
    document.getElementById('ship_fee_display').innerText = new Intl.NumberFormat('vi-VN').format(shipFee) + 'đ';
    document.getElementById('hidden_ship_fee').value = shipFee;
    calculateTotal();
}

// 2. Voucher Tết
function applyVoucher() {
    let code = document.getElementById('voucher_code').value.trim().toUpperCase();
    if(code === 'TETHOMNAY' || code === 'LONGPHAMTECH') {
        voucherDiscount = 20000;
        alert("🎉 Chúc mừng năm mới! Bạn được lì xì 20.000đ");
    } else {
        voucherDiscount = 0;
        alert("Mã không đúng hoặc đã hết hạn!");
    }
    document.getElementById('voucher_display').innerText = '-' + new Intl.NumberFormat('vi-VN').format(voucherDiscount) + 'đ';
    document.getElementById('hidden_voucher').value = voucherDiscount;
    calculateTotal();
}

// 3. Tính tổng
function calculateTotal() {
    let final = currentSubtotal + shipFee - voucherDiscount;
    if(final < 0) final = 0;
    
    document.getElementById('final_total').innerText = new Intl.NumberFormat('vi-VN').format(final) + 'đ';
    
    if(document.getElementById('pay_bank').checked) {
        updateQR(final);
    }
}

// 4. QR Code
function updateQR(amount) {
    const qrImg = document.getElementById('qr_img');
    let qrUrl = `https://img.vietqr.io/image/<?= $bank_id ?>-<?= $account_no ?>-compact2.png?amount=${amount}&addInfo=Thanh%20toan%20don%20hang%20RESTORE&accountName=<?= urlencode($account_name) ?>`;
    qrImg.src = qrUrl;
}

function toggleQR() {
    const qrSection = document.getElementById('qr_section');
    const isBank = document.getElementById('pay_bank').checked;
    
    if(isBank) {
        qrSection.style.display = 'block';
        let currentTotalText = document.getElementById('final_total').innerText;
        let amount = parseInt(currentTotalText.replace(/\D/g, ''));
        updateQR(amount);
    } else {
        qrSection.style.display = 'none';
    }
}

// 5. Lưu địa chỉ
function saveNewAddress() {
    const btn = document.querySelector('#modalAddAddress button');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
    btn.disabled = true;

    const formData = new URLSearchParams();
    formData.append('fullname', document.getElementById('new_name').value);
    formData.append('phone', document.getElementById('new_phone').value);
    formData.append('province', document.getElementById('new_province').value);
    formData.append('detail', document.getElementById('new_detail').value);
    formData.append('is_default', 1); 

    fetch('<?= BASE_URL ?>/product/addAddress', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(res => { 
        if(res.status === 'success') {
            location.reload(); 
        }
    });
}

// Auto select
window.onload = () => {
    // Tự động click vào địa chỉ mặc định (hoặc địa chỉ profile)
    const defaultAddr = document.querySelector('.address-item.active');
    if(defaultAddr) defaultAddr.click();
    
    // Hiệu ứng rơi cánh hoa
    const container = document.getElementById('tet-canvas');
    function createPetal() {
        const petal = document.createElement('div');
        const type = Math.random() > 0.5 ? 'mai' : 'dao';
        petal.classList.add('petal', type);
        petal.style.left = Math.random() * 100 + 'vw';
        const size = Math.random() * 10 + 10;
        petal.style.width = size + 'px';
        petal.style.height = size + 'px';
        const duration = Math.random() * 3 + 4;
        petal.style.animationDuration = duration + 's';
        container.appendChild(petal);
        setTimeout(() => { petal.remove(); }, duration * 1000);
    }
    setInterval(createPetal, 400);
};
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>