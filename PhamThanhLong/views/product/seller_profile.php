<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<?php 
    // Lấy dữ liệu Rating thật từ Model (giả sử Controller đã truyền $ratingData từ hàm getSellerRating)
    // Nếu chưa có, mặc định là 5.0 và 0 đánh giá
    $avg_rating = isset($ratingData->avg_rating) ? (float)$ratingData->avg_rating : 5.0;
    $total_reviews = isset($ratingData->total_reviews) ? (int)$ratingData->total_reviews : 0;
    $stars = round($avg_rating); 
?>

<style>
    .card-product { transition: 0.3s; border: 1px solid transparent; }
    .card-product:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; border-color: #ffba00; }
    .btn-zalo { background-color: #0068ff; color: white; border: none; }
    .btn-zalo:hover { background-color: #0056d2; color: white; }
    .seller-sidebar { position: sticky; top: 100px; }
    .star-active { color: #ffba00; }
    .star-inactive { color: #ddd; }
</style>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center seller-sidebar">
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($seller->username) ?>&background=ffba00&color=fff&size=128" class="rounded-circle shadow-sm" width="120">
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-2" title="Đang trực tuyến"></span>
                </div>
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($seller->fullname) ?></h4>
                <p class="text-muted small mb-3">@<?= htmlspecialchars($seller->username) ?></p>
                
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <span class="badge bg-light text-dark border px-2 py-2 small"><i class="fas fa-calendar-alt text-warning me-1"></i> Tham gia: 2024</span>
                    <span class="badge bg-light text-dark border px-2 py-2 small"><i class="fas fa-shield-check text-success me-1"></i> Đã xác minh</span>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-light">
                            <h5 class="fw-bold mb-0 text-dark"><?= count($products) ?></h5>
                            <small class="text-muted">Tin đăng</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-light">
                            <h5 class="fw-bold mb-0 text-warning">
                                <?= number_format($avg_rating, 1) ?>
                            </h5>
                            <div class="mb-1" style="font-size: 0.7rem;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $stars ? 'star-active' : 'star-inactive' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <small class="text-muted"><?= $total_reviews ?> đánh giá</small>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="tel:<?= $seller->phone ?? '#' ?>" class="btn btn-warning w-100 rounded-pill fw-bold py-2 shadow-sm text-uppercase" style="font-size: 0.85rem;">
                        <i class="fas fa-phone-alt me-2"></i> Gọi điện ngay
                    </a>
                    <a href="https://zalo.me/<?= preg_replace('/[^0-9]/', '', $seller->phone ?? '') ?>" target="_blank" class="btn btn-zalo w-100 rounded-pill fw-bold py-2 shadow-sm text-uppercase" style="font-size: 0.85rem;">
                        <i class="fas fa-comment-dots me-2"></i> Chat qua Zalo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;">Gian hàng của <?= htmlspecialchars($seller->fullname) ?></h5>
                <div class="text-muted small fw-bold"><?= count($products) ?> sản phẩm</div>
            </div>

            <div class="row g-3">
                <?php foreach ($products as $p): ?>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative card-product">
                        <?php if($p->is_vip): ?>
                            <div class="position-absolute top-0 end-0 m-2" style="z-index: 3;">
                                <span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-crown"></i> VIP</span>
                            </div>
                        <?php endif; ?>
                        
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <?php if($p->status == 1): ?>
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.5); z-index: 2;">
                                    <span class="badge bg-danger fs-6 px-3 py-2 border border-2 border-white text-uppercase">Đã bán</span>
                                </div>
                            <?php endif; ?>
                            <img src="/PHAMTHANHLONG2280601786/<?= ltrim($p->image, '/') ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x400?text=RESTORE+ITEM'">
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold text-dark mb-2" style="height: 2.5rem; overflow: hidden; line-height: 1.3;">
                                <?= htmlspecialchars($p->name) ?>
                            </h6>
                            <div class="text-danger fw-bold fs-5 mb-3"><?= number_format($p->price, 0, ',', '.') ?>đ</div>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-2">
                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-warning"></i> <?= $p->location ?></small>
                                <a href="/PHAMTHANHLONG2280601786/product/show/<?= $p->id ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">Xem tin</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>