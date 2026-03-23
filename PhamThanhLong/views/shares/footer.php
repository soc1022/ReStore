<?php
// Gọi Model lấy danh mục (nếu chưa có biến $categories từ Controller/Header)
if (!isset($categories)) {
    require_once 'PhamThanhLong/config/database.php';
    require_once 'PhamThanhLong/models/CategoryModel.php';
    $cateModel = new CategoryModel((new Database())->getConnection());
    $categories = $cateModel->getAll();
}
?>

<footer class="tet-footer text-white pt-5 pb-3 mt-5">
    <div class="tet-border-top"></div>

    <div class="container">
        <div class="row gy-4">
            
            <div class="col-lg-4 col-md-6">
                <h5 class="text-warning fw-bold mb-3 d-flex align-items-center font-monospace">
                    <i class="fas fa-dragon me-2"></i>LONGPHAMTECH
                </h5>
                <p class="text-white-50 small mb-4" style="line-height: 1.6; text-align: justify;">
                    ReStore by <b>LONGPHAMTECH</b> là sàn thương mại điện tử chuyên biệt cho đồ cũ chất lượng cao. Chúng tôi cam kết mang lại sự an toàn tuyệt đối cho mọi giao dịch của bạn trong dịp Tết này.
                </p>
                <div class="d-flex gap-3">
                    <a href="https://www.facebook.com/ghijklong11/" target="_blank" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.tiktok.com/@notr3ady4anything" target="_blank" class="social-btn tiktok"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/@xxxsocial" target="_blank" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase small ls-1 border-bottom border-secondary d-inline-block pb-1">Hỗ trợ</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="javascript:void(0)" onclick="showSupport('process')" class="footer-link"><i class="fas fa-angle-right me-2 text-warning"></i>Quy trình đăng tin</a></li>
                    <li><a href="javascript:void(0)" onclick="showSupport('secure')" class="footer-link"><i class="fas fa-angle-right me-2 text-warning"></i>Thanh toán đảm bảo</a></li>
                    <li><a href="javascript:void(0)" onclick="showSupport('return')" class="footer-link"><i class="fas fa-angle-right me-2 text-warning"></i>Chính sách hoàn tiền</a></li>
                    <li><a href="javascript:void(0)" onclick="showSupport('tips')" class="footer-link"><i class="fas fa-angle-right me-2 text-warning"></i>Mẹo an toàn</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase small ls-1 border-bottom border-secondary d-inline-block pb-1">Danh mục</h6>
                <div class="row g-2 small">
                    <?php if ($categories && count($categories) > 0): 
                        // Chỉ lấy 8 danh mục đầu tiên để footer không quá dài
                        $footerCats = array_slice($categories, 0, 8); 
                        foreach($footerCats as $cat): 
                    ?>
                        <div class="col-6">
                            <a href="<?= BASE_URL ?>/product/search?category=<?= $cat->id ?>" class="footer-link text-truncate">
                                <i class="fas fa-tag me-1 text-secondary" style="font-size: 0.7rem;"></i><?= htmlspecialchars($cat->name) ?>
                            </a>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="col-12 text-muted">Đang cập nhật...</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase small ls-1 border-bottom border-secondary d-inline-block pb-1">Liên hệ</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 small text-white-50">
                    <li class="d-flex"><i class="fas fa-map-marker-alt text-warning mt-1 me-3"></i> <span>TP. Hồ Chí Minh, Việt Nam</span></li>
                    <li class="d-flex"><i class="fas fa-envelope text-warning mt-1 me-3"></i> <span>contact@restore.com</span></li>
                    <li class="d-flex"><i class="fas fa-phone-alt text-warning mt-1 me-3"></i> <span class="text-white fw-bold">+84 1712 2004</span></li>
                    <li class="d-flex"><i class="fas fa-robot text-warning mt-1 me-3"></i> <span>AI System Active</span></li>
                </ul>
            </div>
        </div>

        <hr class="my-4 border-secondary opacity-25">

        <div class="row align-items-center small">
            <div class="col-md-7 text-center text-md-start mb-2 mb-md-0">
                <p class="text-white-50 mb-1">
                    &copy; 2025 Bản quyền thuộc về <strong class="text-white">PHAM THANH LONG</strong> (2280601786)
                </p>
                <div class="text-muted d-flex align-items-center justify-content-center justify-content-md-start" style="font-size: 0.75rem;">
                    <i class="fas fa-code-branch me-2"></i> 
                    <span>Version <span class="text-warning fw-bold">2.5.0</span></span>
                    <span class="mx-2">|</span>
                    <span class="text-danger fw-bold"><i class="fas fa-sun me-1"></i> RESTORE TET Edition</span>
                </div>
            </div>
          <div class="row align-items-center small">
            <div class="col-md-7 text-center text-md-start mb-2 mb-md-0">
                <div class="text-muted d-flex align-items-center justify-content-center justify-content-md-start" style="font-size: 0.75rem;">
                    <i class="fas fa-code-branch me-2"></i> 
                </div>
            </div>
            
            <div class="col-md-5 text-center text-md-end">
                <span class="payment-icon bg-white p-1 rounded d-inline-block align-middle fw-bold text-dark px-2 small" style="height: 32px; line-height: 24px;">RESTORE ®</span>
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" width="45" class="payment-icon bg-white p-1 rounded ms-2" alt="Visa">
            </div>
        </div>
</footer>

<div id="toast-container" class="position-fixed bottom-0 start-0 p-3" style="z-index: 1100;"></div>

<div id="ai-chat-bubble" style="position: fixed; bottom: 30px; right: 30px; z-index: 1000;">
    <button class="btn btn-warning rounded-circle shadow-lg p-3 animate__animated animate__bounceIn" onclick="toggleAIChat()">
        <i class="fas fa-robot fa-2x"></i>
    </button>
</div>

<style>
    /* Nền Footer Tết Luxury */
    .tet-footer {
        background: linear-gradient(180deg, #1f0a0a 0%, #000000 100%);
        position: relative;
    }
    
    /* Viền trên Gradient Đỏ - Vàng */
    .tet-border-top {
        height: 4px;
        width: 100%;
        background: linear-gradient(90deg, #b71c1c, #ffd700, #b71c1c);
        position: absolute;
        top: 0; left: 0;
    }

    /* Link Footer */
    .footer-link { color: #aaa; text-decoration: none; transition: 0.3s; display: block; }
    .footer-link:hover { color: #ffba00; transform: translateX(5px); }
    
    /* Social Buttons */
    .social-btn { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; color: #fff; text-decoration: none; transition: 0.3s; }
    .social-btn:hover { transform: translateY(-3px); color: #fff; border-color: #ffba00; }
    .social-btn.facebook:hover { background: #1877F2; }
    .social-btn.tiktok:hover { background: #ff0050; }
    .social-btn.youtube:hover { background: #FF0000; }

    /* Payment Icons */
    .payment-icon { opacity: 0.8; transition: 0.3s; }
    .payment-icon:hover { opacity: 1; transform: scale(1.05); }

    /* Toast Animation */
    .custom-toast {
        background: rgba(255, 255, 255, 0.98); border-radius: 12px; padding: 12px 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 15px; margin-bottom: 15px;
        border-left: 5px solid #ffba00; width: 320px;
        animation: toastSlideIn 0.5s ease-out, toastFadeOut 0.5s ease-in 4.5s forwards;
    }
    @keyframes toastSlideIn { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes toastFadeOut { from { opacity: 1; } to { opacity: 0; } }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. LOGIC TOAST
    const activities = [
        { user: "Anh Tuấn", action: "vừa thanh toán", item: "iPhone 13 Pro", icon: "fa-shopping-cart" },
        { user: "LONGPHAMTECH", action: "vừa xác minh", item: "Laptop Dell XPS", icon: "fa-shield-alt" },
        { user: "Minh Trang", action: "vừa đăng bán", item: "iPad Pro M2", icon: "fa-tag" },
        { user: "Hệ thống AI", action: "đã bảo vệ", item: "Giao dịch 5.200.000đ", icon: "fa-user-shield" },
        { user: "Hoàng Nam", action: "vừa mua", item: "Sony A7III", icon: "fa-camera" }, 
        { user: "Trang Bùi", action: "vừa mua", item: "Macbook Air", icon: "fa-laptop" }, 
        { user: "Trí 0 R Còn Tí", action: "vừa đăng bán", item: "Sofa Gia Đình", icon: "fa-couch" }, 
        { user: "Văn Hải", action: "vừa mua", item: "Honda Future", icon: "fa-motorcycle" }
    ];

    function showRandomToast() {
        const act = activities[Math.floor(Math.random() * activities.length)];
        const container = document.getElementById('toast-container');
        if(!container) return; 

        const toast = document.createElement('div');
        toast.className = 'custom-toast';
        toast.innerHTML = `
            <div class="bg-warning rounded-circle p-2 text-white d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                <i class="fas ${act.icon}"></i>
            </div>
            <div style="flex: 1;">
                <div class="small fw-bold text-dark">${act.user} <span class="text-muted fw-normal">${act.action}</span></div>
                <div class="small text-warning fw-bold text-truncate" style="max-width: 180px;">${act.item}</div>
                <div class="smaller text-muted" style="font-size: 10px;">Vừa xong • <i class="fas fa-check-circle text-success"></i> Đảm bảo</div>
            </div>
        `;
        
        container.appendChild(toast);
        setTimeout(() => { if(toast) toast.remove(); }, 5000);
    }

    setTimeout(showRandomToast, 3000);
    setInterval(showRandomToast, 12000);

    // 2. SUPPORT POPUP
    function showSupport(type) {
        let title = '', content = '', icon = 'info';
        if (type === 'process') { title = 'Quy trình đăng tin'; content = 'B1: Đăng nhập > B2: Nhấn Đăng tin > B3: Điền thông tin > B4: Duyệt bài.'; icon = 'edit'; }
        else if (type === 'secure') { title = 'Thanh toán đảm bảo'; content = 'Tiền được giữ bởi sàn cho đến khi bạn xác nhận đã nhận được hàng.'; icon = 'success'; }
        else if (type === 'return') { title = 'Chính sách hoàn tiền'; content = 'Hoàn tiền 100% trong 3 ngày nếu sản phẩm lỗi hoặc không đúng mô tả.'; icon = 'error'; }
        else if (type === 'tips') { title = 'Mẹo an toàn'; content = 'Chỉ giao dịch trên sàn. Không chuyển khoản trực tiếp cho người bán lạ.'; icon = 'warning'; }
        Swal.fire({ title: title, text: content, icon: icon, confirmButtonColor: '#ffba00' });
    }

    function toggleAIChat() {
        Swal.fire({ title: 'AI Assistant', text: 'Hệ thống đang khởi động...', icon: 'info', timer: 1500, showConfirmButton: false });
    }
</script>