<?php 
require_once 'PhamThanhLong/helpers/SessionHelper.php';
require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/CategoryModel.php';

SessionHelper::start(); 

if (!defined('BASE_URL')) {
    define('BASE_URL', '/PHAMTHANHLONG2280601786');
}

// 1. Dữ liệu chung
$db = (new Database())->getConnection();
$cateModel = new CategoryModel($db);
$categories = $cateModel->getAll(); 

// [NEW] Thêm mục "Tất cả danh mục" vào cuối danh sách
$allCategory = new stdClass();
$allCategory->id = 'all'; 
$allCategory->name = 'Tất cả danh mục';
$allCategory->image = ''; 
$categories[] = $allCategory; 

$provinces = ["Toàn quốc", "TP. Hồ Chí Minh", "Hà Nội", "Đà Nẵng", "Cần Thơ", "Hải Phòng", "An Giang", "Bà Rịa - Vũng Tàu", "Bắc Giang", "Bắc Kạn", "Bạc Liêu", "Bắc Ninh", "Bến Tre", "Bình Định", "Bình Dương", "Bình Phước", "Bình Thuận", "Cà Mau", "Cao Bằng", "Đắk Lắk", "Đắk Nông", "Điện Biên", "Đồng Nai", "Đồng Tháp", "Gia Lai", "Hà Giang", "Hà Nam", "Hà Tĩnh", "Hải Dương", "Hậu Giang", "Hòa Bình", "Hưng Yên", "Khánh Hòa", "Kiên Giang", "Kon Tum", "Lai Châu", "Lâm Đồng", "Lạng Sơn", "Lào Cai", "Long An", "Nam Định", "Nghệ An", "Ninh Bình", "Ninh Thuận", "Phú Thọ", "Quảng Bình", "Quảng Nam", "Quảng Ngãi", "Quảng Ninh", "Quảng Trị", "Sóc Trăng", "Sơn La", "Tây Ninh", "Thái Bình", "Thái Nguyên", "Thanh Hóa", "Thừa Thiên Huế", "Tiền Giang", "Trà Vinh", "Tuyên Quang", "Vĩnh Long", "Vĩnh Phúc", "Yên Bái", "Phú Yên"];

// --- LOGIC HIỂN THỊ MODAL ---
$isAdmin = SessionHelper::isAdmin();
$displayName = $_SESSION['fullname'] ?? ($_SESSION['username'] ?? 'Khách');

if ($isAdmin) {
    $modalColor = '#dc3545'; // Đỏ Admin
    $modalRole = 'Quản Trị Viên';
    $modalIcon = 'fa-user-shield';
    $modalTitle = 'Kết thúc phiên làm việc?'; // Tiêu đề riêng cho Admin
    $modalMsg = 'Hệ thống sẽ đóng phiên quản trị và đưa bạn về trang đăng nhập.';
    $modalCancelBtn = 'Quay lại làm việc'; // Nút hủy riêng cho Admin
} else {
    $modalColor = '#ffba00'; // Vàng User
    $modalRole = $displayName;
    $modalIcon = 'fa-id-badge';
    $modalTitle = 'Bạn muốn rời đi?'; // Tiêu đề riêng cho User
    $modalMsg = 'Hàng ngàn ưu đãi hấp dẫn vẫn đang chờ đón bạn khám phá.';
    $modalCancelBtn = 'Tiếp tục mua sắm'; // Nút hủy riêng cho User
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restore - Đồ Cũ Giá Tốt</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/public/images/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>
    
    <script>const APP_URL = "<?= BASE_URL ?>";</script>
    
    <style>
        :root { --restore-red: #b71c1c; --restore-gold: #ffd700; --restore-dark: #1a1a1a; --admin-sidebar-width: 260px; }
        body { background-color: #fcfcfc; font-family: 'Segoe UI', Tahoma, sans-serif; min-height: 100vh; display: flex; flex-direction: column; overflow-x: hidden; }

        /* === [MODAL POPUP TRONG SUỐT] === */
        #logoutOverlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: 999999;
            background-color: rgba(0, 0, 0, 0.8); /* Nền tối đồng bộ login */
            backdrop-filter: blur(10px);
            justify-content: center; align-items: center;
            animation: fadeIn 0.2s ease-out;
        }
        .logout-box {
            background: #1e1e1e; padding: 30px; border-radius: 25px; /* Nền tối card login */
            width: 90%; max-width: 350px; text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5); 
            border: 1px solid #333; /* Viền mỏng đồng bộ login */
            transform: scale(0.9); animation: popUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        @keyframes popUp { to { transform: scale(1); } }
        .logout-role-badge { 
            display: inline-block; padding: 5px 15px; border-radius: 50px; 
            color: #000; font-weight: 800; font-size: 0.75rem; 
            margin-bottom: 15px; text-transform: uppercase;
            background: linear-gradient(45deg, #ffba00, #ff8c00); /* Gradient vàng đồng bộ login */
        }
         .logout-btn-cancel {
            background: #2c2c2c; color: #fff; border: 1px solid #444;
            border-radius: 12px; padding: 10px 20px; font-weight: 700; transition: 0.3s;
        }
         .logout-btn-confirm {
            background: linear-gradient(45deg, #ffba00, #ff8c00); color: #000;
            border: none; border-radius: 12px; padding: 10px 20px; font-weight: 800; transition: 0.3s;
        }
        /* CSS Header cũ */
        #admin-header { height: 60px; background: #fff; border-bottom: 2px solid var(--restore-gold); position: fixed; top: 0; left: 0; right: 0; z-index: 1000; display: flex; align-items: center; justify-content: space-between; padding: 0 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        #column-left { width: var(--admin-sidebar-width); height: 100vh; background: linear-gradient(180deg, #8E0E00, #1F1C18); position: fixed; top: 60px; left: 0; z-index: 900; overflow-y: auto; transition: 0.3s; border-right: 1px solid var(--restore-gold); box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        #profile-admin { padding: 25px 20px; border-bottom: 1px solid rgba(255, 215, 0, 0.3); background: rgba(0,0,0,0.2); display: flex; align-items: center; gap: 12px; }
        #profile-admin img { width: 45px; height: 45px; border-radius: 50%; border: 2px solid var(--restore-gold); object-fit: cover; }
        #profile-admin div { color: #fff; font-weight: bold; }
        #profile-admin small { color: var(--restore-gold); display: block; font-size: 0.8rem; font-weight: normal; }
        #menu-admin { list-style: none; padding: 0; margin: 0; }
        #menu-admin > li > a { color: rgba(255,255,255,0.8); display: block; padding: 15px 20px; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.05); transition: 0.3s; font-size: 14px; display: flex; align-items: center; }
        #menu-admin > li > a i { width: 25px; text-align: center; margin-right: 10px; font-size: 16px; color: var(--restore-gold); }
        #menu-admin > li > a:hover, #menu-admin > li.active > a { color: #fff; background: rgba(255, 215, 0, 0.15); border-left: 4px solid var(--restore-gold); padding-left: 16px; }
        .admin-container { margin-left: var(--admin-sidebar-width) !important; padding-top: 80px; padding-right: 20px; padding-left: 20px; transition: 0.3s; width: auto !important; max-width: none !important; }
        @media (max-width: 768px) { #column-left { transform: translateX(-100%); } .admin-container { margin-left: 0 !important; } #btn-toggle-sidebar { display: block !important; } }
        #btn-toggle-sidebar { display: none; cursor: pointer; font-size: 20px; color: var(--restore-red); }
        .navbar-restore { background: linear-gradient(90deg, #8E0E00, #1F1C18); padding: 10px 0; border-bottom: 2px solid var(--restore-gold); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .nav-link-custom { color: #fff !important; font-weight: 600; text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 6px; transition: all 0.2s; padding: 8px 12px; border-radius: 10px; cursor: pointer; }
        .nav-link-custom:hover { background: rgba(255, 215, 0, 0.2); color: var(--restore-gold) !important; transform: translateY(-1px); }
        .nav-link-custom i { color: var(--restore-gold); }
        .user-avatar-nav { width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--restore-gold); object-fit: cover; }
        .dropdown { position: relative; }
        .dropdown:hover .dropdown-menu { display: block; animation: fadeIn 0.2s; }
        .dropdown-menu { z-index: 99999 !important; margin-top: 0 !important; top: 100%; right: 0; left: auto; border-top: 3px solid var(--restore-red); padding-top: 5px; }
        .hero-slider { position: relative; margin-bottom: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); border-bottom-left-radius: 50px; border-bottom-right-radius: 50px; overflow: hidden; }
        .carousel-item { height: 400px; }
        .carousel-item img { object-fit: cover; height: 100%; width: 100%; filter: brightness(0.85); }
        .carousel-caption { bottom: 30%; text-shadow: 2px 2px 8px rgba(0,0,0,0.8); }
        .carousel-caption h1 { font-size: 3.5rem; font-weight: 800; }
        .search-wrapper { max-width: 900px; margin: -60px auto 30px; background: white; border-radius: 20px; padding: 8px; display: flex; align-items: center; box-shadow: 0 15px 35px rgba(0,0,0,0.1); height: 70px; position: relative; z-index: 10; }
        .search-input { border: none; outline: none; padding: 0 20px; flex-grow: 1; height: 100%; font-size: 16px; width: 100%; }
        .filter-select { border: none; border-left: 2px solid #eee; padding: 0 15px; height: 40px; font-weight: 600; outline: none; background: transparent; max-width: 180px; cursor: pointer; color: #555; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .btn-search { background: var(--restore-red); color: #fff; border: none; border-radius: 15px; font-weight: 800; height: 100%; padding: 0 30px; transition: 0.3s; white-space: nowrap; }
        .btn-search:hover { background: #8E0E00; transform: scale(1.02); }
        .category-item { transition: 0.3s; text-decoration: none; display: block; position: relative; z-index: 5; }
        .cat-icon { width: 64px; height: 64px; margin: 0 auto; border-radius: 20px; display: flex; align-items: center; justify-content: center; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #eee; overflow: hidden; }
        .category-item:hover .cat-icon { transform: translateY(-8px); background: var(--restore-red); border-color: var(--restore-red); }
        .category-item:hover .cat-icon img.svg-icon { filter: brightness(0) invert(1); }
        .category-item:hover span { color: var(--restore-red) !important; font-weight: bold; }
        #tet-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 999999; }
        .petal { position: absolute; width: 15px; height: 15px; background-size: cover; opacity: 0.8; animation: fall linear infinite; }
        .petal.mai { background: #ffd700; border-radius: 50% 0 50% 50%; box-shadow: 0 0 5px #ffeb3b; }
        .petal.dao { background: #ffb6c1; border-radius: 0 50% 50% 50%; box-shadow: 0 0 5px #ff69b4; }
        @keyframes fall { 0% { transform: translateY(-10vh) translateX(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(100vh) translateX(100px) rotate(360deg); opacity: 0; } }
        @media (max-width: 768px) { .hero-slider { display: none; } .search-wrapper { margin-top: 20px; flex-direction: column; height: auto; padding: 15px; width: 90%; } .search-input { height: 45px; margin-bottom: 10px; border-bottom: 1px solid #eee; } .filter-select { border-left: none; border-bottom: 1px solid #eee; width: 100%; max-width: 100%; margin-bottom: 15px; } .btn-search { width: 100%; height: 45px; } .nav-link-custom span { display: none; } }
        
        /* [NEW CSS] HỆ THỐNG ĐÁNH GIÁ 5 SAO */
        .rate { float: left; height: 46px; padding: 0 10px; }
        .rate:not(:checked) > input { position:absolute; top:-9999px; }
        .rate:not(:checked) > label { float:right; width:1em; overflow:hidden; white-space:nowrap; cursor:pointer; font-size:30px; color:#ccc; }
        .rate:not(:checked) > label:before { content: '★'; }
        .rate > input:checked ~ label { color: #ffc700; }
        .rate:not(:checked) > label:hover, .rate:not(:checked) > label:hover ~ label { color: #deb217; }
        .rate > input:checked + label:hover, .rate > input:checked + label:hover ~ label, .rate > input:checked ~ label:hover, .rate > input:checked ~ label:hover ~ label, .rate > label:hover ~ input:checked ~ label { color: #c59b08; }
    </style>
</head>
<body>

<div id="logoutOverlay">
    <div class="logout-box">
        <div class="mb-4 d-flex justify-content-center">
            <div style="font-size: 2rem; font-weight: 900; letter-spacing: -1px; color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-shopping-bag" style="background: linear-gradient(45deg, #ffba00, #ff8c00); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(0 0 5px rgba(255, 186, 0, 0.3)); font-size: 1.5rem;"></i>
                RE<span style="color: #ffba00; text-shadow: 0 0 15px rgba(255, 186, 0, 0.5);">STORE</span>
            </div>
        </div>
        
        <div class="logout-role-badge" style="background: <?= $modalColor ?>; color: <?= ($isAdmin ? '#fff' : '#000') ?>;">
            <i class="fas <?= $modalIcon ?> me-1"></i> <?= htmlspecialchars($modalRole) ?>
        </div>

        <h5 class="fw-bold mb-2 text-white"><?= $modalTitle ?></h5>
        <p class="text-muted small mb-4 px-2"><?= $modalMsg ?></p>

        <div class="d-flex flex-column gap-2 justify-content-center align-items-center">
            <form action="<?= BASE_URL ?>/account/logout_final" method="POST" class="m-0 w-100">
                <button type="submit" class="logout-btn-confirm w-100 shadow-sm py-2" style="background: <?= $modalColor ?>; color: <?= ($isAdmin ? '#fff' : '#000') ?>; border:none; font-weight: 800; border-radius: 12px;">
                    Đăng xuất
                </button>
            </form>
            
            <button onclick="closeLogoutModal()" class="w-100 py-2" style="font-size: 0.85rem; border: none; background: transparent; color: #888; font-weight: 600; transition: 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#888'">
                <?= $modalCancelBtn ?>
            </button>
        </div>
    </div>
</div>

<div id="tet-canvas"></div>

<?php if (SessionHelper::isLoggedIn() && SessionHelper::isAdmin()): ?>
    <header id="admin-header">
        <div class="d-flex align-items-center gap-3">
            <div id="btn-toggle-sidebar"><i class="fas fa-bars"></i></div>
            <a href="<?= BASE_URL ?>/product/adminDashboard" class="text-decoration-none d-flex align-items-center">
                <i class="fas fa-dragon fa-lg text-danger me-2"></i> 
                <span class="fw-bold text-dark fs-5">RESTORE <small class="text-warning">ADMIN</small></span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= BASE_URL ?>/product/index" class="btn btn-outline-danger btn-sm rounded-pill fw-bold"><i class="fas fa-store me-1"></i> Ra trang chủ</a>
            <a href="javascript:void(0)" onclick="showLogoutModal()" class="text-secondary text-decoration-none fw-bold" title="Đăng xuất"><i class="fas fa-sign-out-alt fa-lg text-danger"></i></a>
        </div>
    </header>

    <nav id="column-left">
        <div id="profile-admin">
            <?php 
                $uName = $_SESSION['username'] ?? 'Admin';
                $uAvatar = $_SESSION['avatar'] ?? '';
                $avatarUrl = (!empty($uAvatar)) ? ((strpos($uAvatar, 'http') === 0) ? $uAvatar : BASE_URL . '/' . $uAvatar) : "https://ui-avatars.com/api/?name=" . urlencode($uName) . "&background=ffd700&color=000";
            ?>
            <img src="<?= $avatarUrl ?>" alt="Admin">
            <div><?= htmlspecialchars($uName) ?><small><i class="fas fa-circle text-success" style="font-size: 8px;"></i> Online</small></div>
        </div>
        <ul id="menu-admin">
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'adminDashboard') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/product/adminDashboard"><i class="fas fa-tachometer-alt"></i> Tổng quan</a></li>
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'myProducts') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/product/myProducts"><i class="fas fa-check-double"></i> Duyệt tin đăng</a></li>
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'tracking') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/product/tracking"><i class="fas fa-shipping-fast"></i> Quản lý đơn hàng</a></li>
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'manageUsers') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/account/manageUsers"><i class="fas fa-users"></i> Thành viên</a></li>
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'revenueReport') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/product/revenueReport"><i class="fas fa-chart-pie"></i> Báo cáo doanh thu</a></li>
            <li class="<?= (strpos($_SERVER['REQUEST_URI'], 'systemSettings') !== false) ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/product/systemSettings"><i class="fas fa-cogs"></i> Cài đặt hệ thống</a></li>
        </ul>
    </nav>
    <style>.container, .container-fluid { margin-left: var(--admin-sidebar-width) !important; padding-top: 80px; width: auto !important; max-width: none !important; padding-right: 30px; transition: 0.3s; } @media (max-width: 768px) { .container, .container-fluid { margin-left: 0 !important; } }</style>

<?php else: ?>
    <nav class="navbar-restore shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= BASE_URL ?>/product/index" class="fw-bold fs-3 text-white text-decoration-none d-flex align-items-center">
                <i class="fas fa-dragon me-2 text-warning"></i> RESTORE 
            </a>

            <div class="d-flex align-items-center gap-1">
                <a href="<?= BASE_URL ?>/product/create" class="nav-link-custom fw-bold me-2" style="background: rgba(255,215,0,0.2); border:1px solid #ffd700;">
                    <i class="fas fa-plus-circle text-warning fs-5"></i> <span class="d-none d-sm-inline text-warning">ĐĂNG TIN</span>
                </a>
                
                <a href="<?= BASE_URL ?>/product/cart" class="nav-link-custom position-relative">
                    <i class="fas fa-shopping-cart fs-5"></i> <span class="d-none d-lg-inline">GIỎ HÀNG</span>
                    <?php $cCount = (isset($_SESSION['cart'])) ? count($_SESSION['cart']) : 0; ?>
                    <?php if($cCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light"><?= $cCount ?></span>
                    <?php endif; ?>
                </a>

                <?php if (SessionHelper::isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/product/tracking" class="nav-link-custom"><i class="fas fa-route"></i> <span class="d-none d-lg-inline">LỘ TRÌNH</span></a>
                    <a href="<?= BASE_URL ?>/product/myProducts" class="nav-link-custom"><i class="fas fa-store"></i> <span class="d-none d-lg-inline">TIN CỦA TÔI</span></a>
                    
                    <div class="dropdown">
                        <a href="<?= BASE_URL ?>/account/profile" class="nav-link-custom dropdown-toggle" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <?php 
                                $uName = $_SESSION['username'] ?? 'User';
                                $uAvatar = $_SESSION['avatar'] ?? '';
                                $avatarUrl = (!empty($uAvatar)) ? ((strpos($uAvatar, 'http') === 0) ? $uAvatar : BASE_URL . '/' . $uAvatar) : "https://ui-avatars.com/api/?name=" . urlencode($uName) . "&background=ffd700&color=000";
                            ?>
                            <img src="<?= $avatarUrl ?>" class="user-avatar-nav" alt="User">
                            <span class="d-none d-md-inline ms-1 text-warning"><?= strtoupper($uName) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                            <li><a class="dropdown-item py-2 fw-bold" href="<?= BASE_URL ?>/account/profile"><i class="fas fa-user-circle me-2 text-danger"></i>Hồ sơ</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="javascript:void(0)" onclick="showLogoutModal()"><i class="fas fa-power-off me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/account/login" class="nav-link-custom"><i class="fas fa-sign-in-alt me-1"></i> ĐĂNG NHẬP</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
<?php endif; ?>

<?php 
$uri = $_SERVER['REQUEST_URI'];
if (!SessionHelper::isAdmin()):
    $hiddenBannerPages = ['cart', 'checkout', 'success', 'tracking', 'show', 'create', 'profile', 'search', 'login', 'register', 'myProducts', 'help'];
    $isSub = false;
    foreach ($hiddenBannerPages as $p) { if (strpos($uri, $p) !== false) { $isSub = true; break; } }

    if (!$isSub): 
?>
<div id="heroCarousel" class="carousel slide hero-slider animate__animated animate__fadeIn" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="<?= BASE_URL ?>/public/images/banner.png" class="d-block w-100">
            <div class="carousel-caption d-none d-md-block">
                <h1 class="animate__animated animate__zoomIn">Khai Xuân Đắc Lộc</h1>
                <p>Săn hàng cũ - Rước vận may đầu năm</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=2101&auto=format&fit=crop" class="d-block w-100">
            <div class="carousel-caption d-none d-md-block">
                <h1>Công Nghệ Giá Tốt</h1>
                <p>Nâng cấp thiết bị với chi phí tối ưu nhất</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=2070&auto=format&fit=crop" class="d-block w-100">
            <div class="carousel-caption d-none d-md-block">
                <h1>Phong Cách Bền Vững</h1>
                <p>Thời trang 2hand - Xu hướng xanh cho tương lai</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>

<div class="container">
    <div class="search-wrapper animate__animated animate__fadeInUp">
        <form action="<?= BASE_URL ?>/product/search" method="GET" class="d-flex w-100 align-items-center flex-wrap flex-md-nowrap">
            <i class="fas fa-search text-muted ms-3 d-none d-md-block"></i>
            <input type="text" name="keyword" class="search-input" placeholder="Bạn đang tìm gì? (iPhone, xe máy...)" value="<?= $_GET['keyword'] ?? '' ?>">
            <select name="location" class="filter-select text-truncate">
                <?php foreach ($provinces as $p): ?>
                    <option value="<?= htmlspecialchars($p) ?>" <?= (isset($_GET['location']) && $_GET['location'] == $p) ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-search">TÌM KIẾM</button>
        </form>
    </div>

 <div class="row row-cols-3 row-cols-md-6 g-4 text-center mb-5 animate__animated animate__fadeInUp" style="margin-top: 30px;">
        <?php 
        // 1. Khai báo biến đường dẫn trước
        $localPath = BASE_URL . '/public/images/';

        // 2. Sau đó mới sử dụng biến $localPath trong mảng
        $iconMap = [
            'Điện thoại'   => $localPath . '17prm.png',
            'Thời trang'   => $localPath . 'fs.jpg',
            'Thú cưng'     => $localPath . 'pet.jpg',
            'Xe cộ'        => $localPath . 'xemay.jpg', 
            'Đồ gia dụng'  => $localPath . 'sf.jpg',
            'Đồ điện tử'   => $localPath . 'ipad.jpg',
            'Bất động sản' => $localPath . 'bds.png',
            'Phụ kiện'     => $localPath . 'phukien.png',

            // [NEW] Icon cho mục "Tất cả danh mục" (Dùng icon online)
            'Tất cả danh mục' => 'https://cdn-icons-png.flaticon.com/512/3843/3843517.png',

            // Các mục chưa có ảnh local thì dùng icon online tạm
            'Laptop'       => 'https://cdn-icons-png.flaticon.com/512/428/428001.png',
            'Việc làm'     => 'https://cdn-icons-png.flaticon.com/512/1584/1584911.png',
            'Sản phẩm khác'=> 'https://cdn-icons-png.flaticon.com/512/1046/1046762.png',
        ];

        if ($categories && count($categories) > 0):
            foreach($categories as $cat): 
                // Ảnh mặc định
                $imgUrl = 'https://cdn-icons-png.flaticon.com/512/776/776629.png'; 
                
                // Kiểm tra trong Map
                if (isset($iconMap[$cat->name])) {
                    $imgUrl = $iconMap[$cat->name];
                } 
                // Kiểm tra ảnh trong DB
                elseif (!empty($cat->image)) {
                     $imgUrl = BASE_URL . '/' . ltrim($cat->image, '/');
                }
        ?>
        <div class="col">
            <a href="<?= BASE_URL ?>/product/search?category=<?= urlencode($cat->id) ?>" class="category-item text-decoration-none">
                <div class="cat-icon p-2">
                    <img src="<?= $imgUrl ?>" class="img-fluid" width="40" height="40" style="object-fit: contain;" 
                         alt="<?= htmlspecialchars($cat->name) ?>"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/776/776629.png';">
                </div>
                <span class="fw-bold text-dark d-block mt-2 small text-truncate px-1"><?= htmlspecialchars($cat->name) ?></span>
            </a>
        </div>
        <?php endforeach; else: echo '<div class="col-12 text-muted">Đang cập nhật danh mục...</div>'; endif; ?>
    </div>
</div>
<?php endif; endif; ?>

<div class="modal fade" id="reorderFailModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 p-3" style="background: #fff;">
      <div class="modal-body text-center">
        <div class="mb-3 mt-2 animate__animated animate__tada">
             <i class="fas fa-exclamation-circle fa-5x" style="color: #ffba00;"></i>
        </div>
        
        <h4 class="fw-bold mb-2" style="color: #b71c1c;">Rất tiếc!</h4>
        
        <p class="fs-6 text-muted mb-4 px-3">
            Sản phẩm trong đơn cũ đã bị <strong>bán hết</strong> hoặc <strong>ngừng kinh doanh</strong>. Vui lòng chọn sản phẩm khác nhé!
        </p>
        
        <button type="button" class="btn fw-bold px-5 py-2 rounded-pill shadow-sm" 
                data-bs-dismiss="modal" 
                style="background: linear-gradient(45deg, #ffba00, #ff8800); color: #fff; border: none; transition: all 0.3s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(255, 186, 0, 0.4)'" 
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
            Đã Hiểu
        </button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="orderItemsModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content rounded-4 border-0 shadow-lg"><div class="modal-header bg-warning bg-gradient text-dark border-0 py-3"><h5 class="modal-title fw-bold"><i class="fas fa-box-open me-2"></i>Chi tiết gói hàng</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body p-4 bg-light" id="orderItemsContent"><div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-warning mb-3"></i><p class="text-muted fw-bold">Đang tải thông tin...</p></div></div></div></div></div>

<div class="modal fade" id="cancelModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form action="<?= BASE_URL ?>/product/submitCancel" method="POST" class="modal-content rounded-4 border-0 shadow-lg"><div class="modal-header bg-danger text-white border-0 py-3"><h5 class="modal-title fw-bold"><i class="fas fa-times-circle me-2"></i>Lý do hủy đơn hàng</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-4 bg-light"><input type="hidden" name="order_id" id="cancelOrderId"><div class="mb-3"><label class="form-label fw-bold text-dark">Vui lòng chọn lý do:</label><div class="vstack gap-2"><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r1" value="Thay đổi ý định" checked onchange="document.getElementById('customReason').value=this.value"><label class="form-check-label fw-medium w-100" for="r1">🤔 Thay đổi ý định</label></div><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r2" value="Tìm thấy giá rẻ hơn" onchange="document.getElementById('customReason').value=this.value"><label class="form-check-label fw-medium w-100" for="r2">💸 Tìm thấy giá rẻ hơn</label></div><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r4" value="" onchange="document.getElementById('customReason').value=''; document.getElementById('customReason').focus()"><label class="form-check-label fw-medium w-100" for="r4">✍️ Lý do khác</label></div></div></div><div class="mb-3"><textarea name="reason" id="customReason" class="form-control shadow-sm" rows="3" required placeholder="Nhập lý do cụ thể..." style="resize: none;">Thay đổi ý định</textarea></div></div><div class="modal-footer border-0 bg-light py-3"><button type="button" class="btn btn-secondary rounded-pill fw-bold" data-bs-dismiss="modal">Đóng</button><button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Gửi yêu cầu Hủy</button></div></form></div></div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= BASE_URL ?>/index.php?controller=product&action=submitReview" method="POST">
        <div class="modal-header border-0 pb-0" style="background: linear-gradient(90deg, #ffba00, #ff8800);">
          <h5 class="modal-title fw-bold text-white"><i class="fas fa-star me-2"></i> Đánh Giá Sản Phẩm</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 pt-2 bg-light">
          <input type="hidden" name="product_id" id="review_product_id" value="">
          
          <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded bg-white shadow-sm mt-3">
             <img id="review_product_img" src="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 1px solid #ddd; display:none;">
             <div>
                 <div id="review_product_name" class="fw-bold text-dark" style="font-size: 1rem;">Đang tải...</div>
                 <div class="text-muted small">Phân loại hàng: Mặc định</div>
             </div>
          </div>

          <div class="text-center mb-3">
             <label class="d-block text-secondary fw-bold mb-2">Chất lượng sản phẩm thế nào?</label>
             <div class="rate d-inline-block">
                <input type="radio" id="star5" name="rating" value="5" checked />
                <label for="star5" title="Tuyệt vời">5 stars</label>
                <input type="radio" id="star4" name="rating" value="4" />
                <label for="star4" title="Tốt">4 stars</label>
                <input type="radio" id="star3" name="rating" value="3" />
                <label for="star3" title="Bình thường">3 stars</label>
                <input type="radio" id="star2" name="rating" value="2" />
                <label for="star2" title="Tệ">2 stars</label>
                <input type="radio" id="star1" name="rating" value="1" />
                <label for="star1" title="Rất tệ">1 star</label>
              </div>
          </div>

          <div class="mb-3">
            <textarea name="comment" class="form-control" rows="4" placeholder="Hãy chia sẻ cảm nhận của bạn về sản phẩm này nhé..." style="background: #fff; border: 1px solid #ced4da;"></textarea>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn text-white fw-bold py-2" style="background: linear-gradient(45deg, #b71c1c, #d32f2f);">Gửi Đánh Giá</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showLogoutModal() { document.getElementById('logoutOverlay').style.display = 'flex'; }
    function closeLogoutModal() { document.getElementById('logoutOverlay').style.display = 'none'; }

    document.addEventListener("DOMContentLoaded", function() {
        const btnMenu = document.getElementById('btn-toggle-sidebar');
        const colLeft = document.getElementById('column-left');
        if(btnMenu && colLeft) {
            btnMenu.addEventListener('click', function() {
                if (colLeft.style.transform === 'translateX(0px)') { colLeft.style.transform = 'translateX(-100%)'; } 
                else { colLeft.style.transform = 'translateX(0px)'; }
            });
        }
        
        // Hiệu ứng hoa rơi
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

        // [FIX LỖI TỐI MÀN HÌNH] Xử lý Popup Báo Lỗi Mua Lại
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('msg') === 'reorder_fail') {
            // 1. Khởi tạo Modal chuẩn Bootstrap
            var errorModalEl = document.getElementById('reorderFailModal');
            var errorModal = new bootstrap.Modal(errorModalEl, {
                backdrop: 'static', // Không cho click ra ngoài để tắt bừa
                keyboard: false
            });
            
            // 2. Hiện Modal
            errorModal.show();
            
            // 3. Xử lý sự kiện khi Modal tắt hẳn (để xóa lớp đen backdrop)
            errorModalEl.addEventListener('hidden.bs.modal', function () {
                // Xóa sạch các lớp phủ còn sót lại
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.paddingRight = '';
                document.body.style.overflow = 'auto'; // Cho phép cuộn trang lại
            });

            // 4. Xóa param trên URL để F5 không hiện lại
            const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + "?controller=account&action=orders";
            window.history.pushState({path: newUrl}, '', newUrl);
        }
    });
</script>
</body>
</html>