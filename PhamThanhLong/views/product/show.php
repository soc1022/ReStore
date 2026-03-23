<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* CSS RIÊNG CHO TRANG CHI TIẾT */
    body { background-color: #f4f6f9; }
    
    .breadcrumb-item a { color: #ff8800; text-decoration: none; font-weight: 600; }
    .breadcrumb-item.active { color: #6c757d; }
    
    .product-detail-card { border-radius: 20px; overflow: hidden; border: none; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    
    .image-container { background-color: #fff; position: relative; min-height: 450px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .image-container img { transition: 0.5s; }
    .image-container:hover img { transform: scale(1.05); }
    
    .product-title { font-size: 2rem; font-weight: 800; color: #1a1a1a; letter-spacing: -0.5px; }
    .price-tag { font-size: 2.5rem; color: #d0021b; font-weight: 800; text-shadow: 2px 2px 0px rgba(208, 2, 27, 0.1); }
    
    /* Labels */
    .category-label { background-color: #fff3cd; color: #856404; padding: 6px 14px; border-radius: 30px; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; }
    .location-label { background-color: #e8f5e9; color: #2e7d32; padding: 6px 14px; border-radius: 30px; font-weight: 700; font-size: 0.8rem; }
    
    /* Buttons */
    .btn-buy-now { background: linear-gradient(45deg, #ff8800, #ffba00); color: white; border: none; font-weight: 800; transition: 0.3s; border-radius: 12px; box-shadow: 0 5px 15px rgba(255, 136, 0, 0.3); }
    .btn-buy-now:hover { background: linear-gradient(45deg, #e67a00, #ff8800); transform: translateY(-3px); box-shadow: 0 8px 20px rgba(255, 136, 0, 0.4); color: white; }
    
    .btn-cart { border: 2px solid #ffba00; color: #ff8800; background: #fff; border-radius: 12px; font-weight: 800; transition: 0.3s; }
    .btn-cart:hover { background-color: #ffba00; color: #fff; }

    /* Info Box */
    .description-box { background-color: #fafafa; border-radius: 16px; padding: 25px; border-left: 6px solid #ffba00; }
    .seller-card { background: #fff; border: 1px solid #eee; border-radius: 16px; transition: 0.3s; text-decoration: none !important; display: flex; align-items: center; padding: 15px; }
    .seller-card:hover { border-color: #ffba00; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
    
    /* Badges */
    .badge-vip { background: linear-gradient(45deg, #ffba00, #ff8800); color: #fff; box-shadow: 0 4px 15px rgba(255,186,0,0.4); }
    .sold-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center; z-index: 5; backdrop-filter: blur(2px); }
    .sold-stamp { border: 5px solid #fff; color: #fff; padding: 15px 40px; font-weight: 900; font-size: 3rem; transform: rotate(-15deg); text-transform: uppercase; letter-spacing: 5px; }
    
    /* Admin Panel */
    .admin-panel { background: #fff5f5; border: 2px dashed #dc3545; border-radius: 16px; padding: 25px; margin-bottom: 30px; position: relative; }
    .admin-info-list li { margin-bottom: 10px; font-size: 0.95rem; border-bottom: 1px solid #eee; padding-bottom: 5px; }

    /* [NEW] Review Styles */
    .rating-css div { color: #ffe400; font-size: 20px; font-family: sans-serif; font-weight: 800; text-transform: uppercase; }
    .rating-css input { display: none; }
    .rating-css input + label { font-size: 25px; text-shadow: 1px 1px 0 #8f8420; cursor: pointer; }
    .rating-css input:checked + label ~ label { color: #b4b4b4; }
    .rating-css label:active { transform: scale(0.8); transition: 0.3s ease; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInDown">
                    <i class="fas fa-check-circle me-2"></i> Sản phẩm đã được thêm vào giỏ hàng!
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'review_success'): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInDown">
                    <i class="fas fa-star me-2"></i> Cảm ơn bạn đã đánh giá sản phẩm!
                </div>
            <?php endif; ?>

            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/product"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/product/search?category=<?= urlencode($product->category_name ?? '') ?>"><?php echo htmlspecialchars($product->category_name ?? 'Danh mục'); ?></a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"><?php echo htmlspecialchars($product->name); ?></li>
                </ol>
            </nav>
            
            <div class="card product-detail-card mb-5">
                <div class="row g-0">
                    <div class="col-lg-6 image-container p-4">
                        <?php if($product->status == 1): ?>
                            <div class="sold-overlay rounded-4"><div class="sold-stamp">ĐÃ BÁN</div></div>
                        <?php endif; ?>

                        <?php 
                        $imagePath = !empty($product->image) ? $product->image : '';
                        $src = (strpos($imagePath, 'http') === 0) ? $imagePath : BASE_URL . '/' . ltrim($imagePath, '/');
                        ?>
                        <img src="<?php echo $src; ?>" class="img-fluid rounded-4 shadow-sm" style="max-height: 500px; width: 100%; object-fit: contain;" onerror="this.src='https://via.placeholder.com/500x500?text=ReStore+Image'">
                        
                        <?php if($product->is_vip): ?>
                            <div class="position-absolute top-0 start-0 m-4 badge-vip px-3 py-2 rounded-pill fw-bold text-uppercase small shadow-sm">
                                <i class="fas fa-crown me-1"></i> Sản phẩm VIP
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-6">
                        <div class="card-body p-lg-5 p-4 h-100 d-flex flex-column">
                            
                            <div class="mb-3">
                                <span class="category-label me-2"><i class="fas fa-layer-group me-1"></i><?php echo htmlspecialchars($product->category_name ?? 'Đồ cũ'); ?></span>
                                <span class="location-label"><i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($product->location ?? 'Toàn quốc'); ?></span>
                            </div>

                            <h1 class="product-title mb-2"><?php echo htmlspecialchars($product->name); ?></h1>
                            
                            <div class="d-flex align-items-center mb-4 text-muted small">
                                <span class="me-3"><i class="far fa-clock me-1"></i> <?= (isset($product->created_at) && !empty($product->created_at)) ? date('d/m/Y', strtotime($product->created_at)) : 'Vừa xong' ?></span>
                                <span><i class="far fa-eye me-1"></i> <?= rand(100, 999) ?> lượt xem</span>
                            </div>

                            <div class="price-tag mb-4">
                                <?php echo number_format($product->price, 0, ',', '.'); ?> <small style="font-size: 1.5rem; color: #999;">₫</small>
                            </div>

                            <?php if (SessionHelper::isAdmin()): ?>
                                <div class="admin-panel shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-bold text-danger m-0"><i class="fas fa-user-shield me-2"></i>PANEL QUẢN TRỊ</h6>
                                        <span class="badge bg-dark">Admin View</span>
                                    </div>
                                    <ul class="admin-info-list list-unstyled mb-3 bg-white p-3 rounded-3 border">
                                        <li><i class="fas fa-hashtag text-warning"></i> ID Sản phẩm: <strong>#<?= $product->id ?></strong></li>
                                        <li><i class="fas fa-user text-warning"></i> Người bán: <strong><?= htmlspecialchars($product->seller_username ?? 'Unknown') ?></strong> (ID: <?= $product->seller_id ?? 'N/A' ?>)</li>
                                        <li><i class="fas fa-phone text-warning"></i> SĐT: <a href="tel:<?= $product->seller_phone ?>" class="fw-bold text-dark text-decoration-none"><?= htmlspecialchars($product->seller_phone ?? 'Chưa cập nhật') ?></a></li>
                                        <li><i class="fas fa-envelope text-warning"></i> Email: <?= htmlspecialchars($product->seller_email ?? 'Ẩn') ?></li>
                                    </ul>
                                    <div class="d-grid gap-2">
                                        <button onclick="confirmDelete(<?= $product->id ?>)" class="btn btn-danger fw-bold rounded-pill shadow-sm">
                                            <i class="fas fa-gavel me-2"></i> XÓA BÀI VI PHẠM
                                        </button>
                                        <a href="<?= BASE_URL ?>/product/myProducts" class="btn btn-light border rounded-pill text-muted fw-bold">
                                            <i class="fas fa-arrow-left me-2"></i> Quay lại danh sách
                                        </a>
                                    </div>
                                </div>
                            
                            <?php else: ?>
                                
                                <div class="seller-card mb-4">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($product->seller_name ?? 'User') ?>&background=ffba00&color=fff&size=128" class="rounded-circle me-3 border border-2 border-white shadow-sm" width="60" height="60">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold text-dark mb-0 fs-5"><?= htmlspecialchars($product->seller_name ?? 'Thành viên ReStore') ?></div>
                                        <div class="small text-muted"><i class="fas fa-check-circle text-success me-1"></i>Đã xác thực • Phản hồi 98%</div>
                                    </div>
                                    <a href="tel:<?= $product->seller_phone ?? '' ?>" class="btn btn-outline-success rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-phone"></i></a>
                                </div>
                                
                                <div class="description-box mb-4 flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-2 text-uppercase ls-1"><i class="fas fa-file-alt me-2 text-warning"></i>Chi tiết sản phẩm</h6>
                                    <p class="text-secondary mb-0" style="white-space: pre-line; line-height: 1.6; font-size: 0.95rem;"><?php echo htmlspecialchars($product->description); ?></p>
                                </div>

                                <?php if($product->status == 0): ?>
                                    <?php if(SessionHelper::getUserId() != $product->user_id): ?>
                                        <div class="row g-2 mt-auto">
                                            <div class="col-md-6">
                                                <a href="<?= BASE_URL ?>/product/addToCart/<?php echo $product->id; ?>?action=add_only" class="btn btn-cart btn-lg w-100 py-3">
                                                    <i class="fas fa-cart-plus me-2"></i> THÊM GIỎ
                                                </a>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="<?= BASE_URL ?>/product/addToCart/<?php echo $product->id; ?>?buy_now=1" class="btn btn-buy-now btn-lg w-100 py-3">
                                                    <i class="fas fa-bolt me-2"></i> MUA NGAY
                                                </a>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <button class="btn btn-light border btn-lg w-100 py-3 fw-bold text-muted mt-auto" disabled>
                                            <i class="fas fa-user-edit me-2"></i> ĐÂY LÀ SẢN PHẨM CỦA BẠN
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-lg w-100 py-3 fw-bold mt-auto" disabled>
                                        <i class="fas fa-box-open me-2"></i> SẢN PHẨM ĐÃ BÁN
                                    </button>
                                <?php endif; ?>

                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 mb-5">
                <div class="card-header bg-white border-0 py-3">
                    <h4 class="fw-bold text-danger mb-0"><i class="fas fa-star me-2"></i>Đánh Giá & Nhận Xét</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(SessionHelper::isLoggedIn()): ?>
                    <div class="review-form mb-5 p-4 bg-light rounded-3">
                        <h6 class="fw-bold mb-3">Viết đánh giá của bạn:</h6>
                        <form action="<?= BASE_URL ?>/product/submitReview" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            
                            <div class="mb-3 rating-css">
                                <div class="star-icon">
                                    <input type="radio" value="1" name="rating" checked id="rating1">
                                    <label for="rating1" class="fa fa-star"></label>
                                    <input type="radio" value="2" name="rating" id="rating2">
                                    <label for="rating2" class="fa fa-star"></label>
                                    <input type="radio" value="3" name="rating" id="rating3">
                                    <label for="rating3" class="fa fa-star"></label>
                                    <input type="radio" value="4" name="rating" id="rating4">
                                    <label for="rating4" class="fa fa-star"></label>
                                    <input type="radio" value="5" name="rating" id="rating5">
                                    <label for="rating5" class="fa fa-star"></label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Sản phẩm thế nào? Hãy chia sẻ cảm nhận của bạn..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger px-4 fw-bold">Gửi Đánh Giá</button>
                        </form>
                    </div>
                    <?php else: ?>
                        <div class="alert alert-warning border-0 rounded-3 mb-4">
                            <i class="fas fa-info-circle me-2"></i> Vui lòng <a href="<?= BASE_URL ?>/account/login" class="fw-bold text-dark text-decoration-underline">Đăng nhập</a> để viết đánh giá.
                        </div>
                    <?php endif; ?>

                    <div class="review-list">
                        <?php if(!empty($reviews)): ?>
                            <?php foreach($reviews as $rv): ?>
                                <div class="d-flex mb-4 border-bottom pb-3">
                                    <img src="<?= !empty($rv->avatar) ? (strpos($rv->avatar, 'http') === 0 ? $rv->avatar : BASE_URL.'/'.$rv->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($rv->fullname) ?>" 
                                         class="rounded-circle me-3 border shadow-sm" width="50" height="50" style="object-fit:cover;">
                                    
                                    <div>
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="fw-bold me-2 text-dark"><?= htmlspecialchars($rv->fullname) ?></span>
                                            <small class="text-muted" style="font-size: 12px;"><i class="far fa-clock me-1"></i> <?= date('d/m/Y H:i', strtotime($rv->created_at)) ?></small>
                                        </div>
                                        
                                        <div class="text-warning mb-2" style="font-size: 13px;">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= $rv->rating ? '' : 'text-secondary opacity-25' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        
                                        <p class="mb-0 text-secondary" style="font-size: 0.95rem;"><?= nl2br(htmlspecialchars($rv->comment)) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="60" class="mb-3 opacity-50">
                                <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Xác nhận xóa cho Admin
function confirmDelete(id) {
    Swal.fire({
        title: 'Gỡ bài đăng này?',
        text: "Hành động này sẽ xóa sản phẩm khỏi hệ thống vĩnh viễn.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa ngay',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASE_URL ?>/product/adminDeleteProduct/' + id;
        }
    })
}
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>