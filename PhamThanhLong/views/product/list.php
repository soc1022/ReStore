<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* --- CẤU HÌNH THEME TẾT LUXURY --- */
    :root { 
        --tet-red: #d32f2f;
        --tet-gold: #ffd700;
        --card-bg: #ffffff;
        --text-dark: #1a1a1a;
    }

    body { background-color: #f9f9f9; }

    /* 1. HIỆU ỨNG TẾT */
    .tet-banner-wrapper {
        background: linear-gradient(135deg, #8E0E00 0%, #1F1C18 100%);
        padding: 15px 0;
        position: relative;
        overflow: hidden;
        border-bottom: 4px solid var(--tet-gold);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        margin-bottom: 30px;
    }
    
    .tet-text {
        font-family: 'Segoe UI', serif;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shimmer 3s infinite linear;
        margin: 0;
        font-size: 1.2rem;
    }
    @keyframes shimmer { 0% {background-position: -200%;} 100% {background-position: 200%;} }

    #tet-canvas {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none; z-index: 9999;
    }
    .petal { position: absolute; width: 15px; height: 15px; opacity: 0.8; animation: fall linear infinite; }
    .petal.mai { background: #ffd700; border-radius: 50% 0 50% 50%; box-shadow: 0 0 5px #ffeb3b; }
    .petal.dao { background: #ffb6c1; border-radius: 0 50% 50% 50%; box-shadow: 0 0 5px #ff69b4; }
    @keyframes fall {
        0% { transform: translateY(-10vh) translateX(0) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) translateX(100px) rotate(360deg); opacity: 0; }
    }

    /* 2. CARD SẢN PHẨM (NÂNG CẤP) */
    .product-card {
        border: none;
        border-radius: 16px;
        background: var(--card-bg);
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
        height: 100%;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }

    /* VIP Styling */
    .vip-card { border: 1px solid #ffd700; background: linear-gradient(to bottom, #fffdf0, #fff); }
    .vip-badge {
        position: absolute; top: 12px; right: 12px;
        background: linear-gradient(45deg, #ffd700, #ff8c00);
        color: #fff; padding: 5px 12px; border-radius: 20px;
        font-size: 0.7rem; font-weight: 800; z-index: 5;
        box-shadow: 0 4px 10px rgba(255, 186, 0, 0.4);
        text-transform: uppercase; letter-spacing: 1px;
    }
    
    /* Sold Styling */
    .sold-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); z-index: 4;
        display: flex; align-items: center; justify-content: center;
        pointer-events: none;
    }
    .sold-text {
        border: 2px solid #fff; color: #fff; padding: 5px 20px;
        font-weight: 900; font-size: 1.2rem; transform: rotate(-15deg);
        background: rgba(255, 0, 0, 0.6); backdrop-filter: blur(2px);
    }

    /* Chi tiết */
    .img-container { height: 220px; overflow: hidden; background: #f8f9fa; position: relative; }
    .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .product-card:hover .img-container img { transform: scale(1.05); }
    
    .price-tag { color: #d32f2f; font-weight: 800; font-size: 1.1rem; }
    .btn-buy {
        background: linear-gradient(to right, #1a1a1a, #000);
        color: #ffd700; border: none; font-weight: 600;
        transition: 0.3s; font-size: 0.8rem;
    }
    .btn-buy:hover { background: #ffd700; color: #000; }

    /* Phân trang */
    .pagination .page-link { border: none; color: #333; font-weight: 600; margin: 0 3px; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
    .pagination .page-item.active .page-link { background-color: #1a1a1a; color: #ffd700; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
</style>

<div class="tet-banner-wrapper">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-none d-md-block"><i class="fas fa-fan fa-spin text-warning" style="--fa-animation-duration: 3s;"></i></div>
        <h4 class="tet-text"><i class="fas fa-star me-2"></i>Merry Christmas - Happy New Year 2026<i class="fas fa-star ms-2"></i></h4>
        <div class="d-none d-md-block"><i class="fas fa-fan fa-spin text-warning" style="--fa-animation-duration: 3s;"></i></div>
    </div>
</div>

<div id="tet-canvas"></div>

<div class="container mt-4 mb-5">
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-pill text-center mb-4 animate__animated animate__fadeInDown" style="background: #d4edda; color: #155724;">
            <i class="fas fa-check-circle me-2"></i> Đã thêm vào giỏ hàng thành công!
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 border-bottom pb-3">
        <div>
            <?php if(isset($_GET['keyword'])): ?>
                <h2 class="fw-bold text-dark mb-1">Kết quả tìm kiếm: "<?= htmlspecialchars($_GET['keyword']) ?>"</h2>
                <a href="<?= BASE_URL ?>/product" class="small text-danger text-decoration-none">Xem tất cả sản phẩm</a>
            <?php else: ?>
                <h2 class="fw-bold text-dark mb-1">Sàn Giao Dịch <span style="color: #d32f2f;">Tết</span></h2>
                <p class="text-muted mb-0 small">Nơi trao đổi những món đồ giá trị & chất lượng</p>
            <?php endif; ?>
        </div>
        
        <?php if (!SessionHelper::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/product/create" class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm text-dark">
                <i class="fas fa-camera me-2"></i>Đăng tin ngay
            </a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 animate__animated animate__fadeInUp">
                    <div class="card product-card h-100 <?= (isset($product->is_vip) && $product->is_vip) ? 'vip-card' : '' ?>">
                        
                        <?php if(isset($product->is_vip) && $product->is_vip): ?>
                            <div class="vip-badge"><i class="fas fa-crown me-1"></i> VIP</div>
                        <?php endif; ?>

                        <?php if(isset($product->status) && $product->status == 1): ?>
                            <div class="sold-overlay">
                                <div class="sold-text">ĐÃ BÁN</div>
                            </div>
                        <?php endif; ?>

                        <?php if (SessionHelper::isAdmin()): ?>
                            <div class="position-absolute top-0 start-0 m-2" style="z-index: 10;">
                                <a href="<?= BASE_URL ?>/product/adminDeleteProduct/<?= $product->id ?>" 
                                   class="btn btn-light btn-sm shadow rounded-circle text-danger"
                                   style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" 
                                   onclick="return confirm('Admin muốn gỡ tin này?');">
                                   <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        <?php endif; ?>

                        <a href="<?= BASE_URL ?>/product/show/<?= $product->id ?>" class="text-decoration-none">
                            <div class="img-container">
                                <img src="<?= BASE_URL ?>/<?= ltrim($product->image, '/') ?>" 
                                     onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                            </div>
                        </a>
                        
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="small text-muted text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                <?= htmlspecialchars($product->category_name ?? 'Đồ cũ'); ?>
                            </div>
                            
                            <h6 class="card-title fw-bold text-dark mb-2 text-truncate">
                                <a href="<?= BASE_URL ?>/product/show/<?= $product->id ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($product->name); ?>
                                </a>
                            </h6>
                            
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <div class="price-tag"><?= number_format($product->price, 0, ',', '.'); ?> đ</div>
                            </div>

                            <hr class="my-2 opacity-10">

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted"><i class="fas fa-map-marker-alt text-warning me-1"></i><?= htmlspecialchars($product->location ?? 'TQ'); ?></span>
                                
                                <?php if(!isset($product->status) || $product->status == 0): ?>
                                    <?php if(SessionHelper::isAdmin()): ?>
                                        <span class="badge bg-light text-dark border">Admin View</span>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>/product/addToCart/<?= $product->id ?>?action=add_only" 
                                           class="btn btn-buy rounded-pill px-3 py-1">
                                           <i class="fas fa-cart-plus"></i>
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill">Sold Out</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="py-5 opacity-50">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/sorry-item-not-found-3328225-2809510.png" width="200" class="mb-3">
                    <h5 class="text-muted">Không tìm thấy sản phẩm nào phù hợp</h5>
                    <a href="<?= BASE_URL ?>/product" class="btn btn-outline-dark rounded-pill mt-3 px-4">Xem tất cả sản phẩm</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if (isset($totalPages) && $totalPages > 1): ?>
        <div class="d-flex justify-content-center mt-5">
            <nav>
                <ul class="pagination">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>"><i class="fas fa-chevron-left"></i></a>
                    </li>
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>"><i class="fas fa-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('tet-canvas');
        if(!container) return;
        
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
    });
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>