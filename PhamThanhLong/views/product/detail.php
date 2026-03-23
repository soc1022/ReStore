<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* Nâng cấp giao diện đồng bộ ReStore */
    .breadcrumb-item a { color: #ff8800; text-decoration: none; font-weight: 500; }
    .product-detail-card { border-radius: 16px; overflow: hidden; border: none; background: #fff; }
    .image-container { background-color: #f8f9fa; border-right: 1px solid #eee; min-height: 400px; display: flex; align-items: center; justify-content: center; }
    .product-title { font-size: 1.8rem; font-weight: 700; color: #222; }
    .price-tag { font-size: 2rem; color: #d0021b; font-weight: 800; }
    .category-label { background-color: #fff3cd; color: #856404; padding: 5px 12px; border-radius: 6px; font-weight: 600; font-size: 0.85rem; }
    .location-label { background-color: #e2f0d9; color: #2e7d32; padding: 5px 12px; border-radius: 6px; font-weight: 600; font-size: 0.85rem; }
    .btn-add-cart { background-color: #ff8800; color: white; border: none; font-weight: bold; transition: 0.3s; border-radius: 8px; }
    .btn-add-cart:hover { background-color: #e67a00; color: white; box-shadow: 0 4px 15px rgba(255, 136, 0, 0.4); transform: translateY(-2px); }
    .description-box { background-color: #fafafa; border-radius: 12px; padding: 20px; border-left: 4px solid #ffba00; }

    /* UI Thông tin người bán mới */
    .seller-card { border-radius: 15px; border: 1px solid #eee; background: #fffdf5; transition: 0.3s; }
    .seller-avatar { width: 60px; height: 60px; object-fit: cover; border: 2px solid #ffba00; border-radius: 50%; }
    .btn-call { background-color: #222; color: #fff; border-radius: 8px; font-weight: 700; transition: 0.3s; }
    .btn-call:hover { background-color: #000; color: #ffba00; transform: scale(1.02); }
    .contact-item { font-size: 0.95rem; color: #444; margin-bottom: 8px; }
    .contact-item i { width: 25px; color: #ff8800; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/PHAMTHANHLONG2280601786/product"><i class="fas fa-home me-1"></i>Sản phẩm</a></li>
                    <li class="breadcrumb-item active text-muted"><?php echo htmlspecialchars($product->name); ?></li>
                </ol>
            </nav>
            
            <div class="card product-detail-card shadow-lg">
                <div class="row g-0">
                    <div class="col-md-5 image-container p-4">
                        <?php 
                        $imagePath = !empty($product->image) ? $product->image : '';
                        $src = "/PHAMTHANHLONG2280601786/" . ltrim($imagePath, '/');
                        ?>
                        
                        <?php if (!empty($imagePath) && file_exists($imagePath)): ?>
                            <img src="<?php echo $src; ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 450px; width: 100%; object-fit: contain;" alt="Product Image">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/500x500?text=HÌNH+ẢNH+RESTORE" class="img-fluid rounded-3" alt="No Image">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-7">
                        <div class="card-body p-lg-5 p-4">
                            <div class="d-flex gap-2 mb-3">
                                <span class="category-label">
                                    <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại'); ?>
                                </span>
                                <span class="location-label">
                                    <i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($product->location ?? 'Toàn quốc'); ?>
                                </span>
                            </div>

                            <h1 class="product-title mb-3"><?php echo htmlspecialchars($product->name); ?></h1>
                            
                            <div class="price-tag mb-4">
                                <?php echo number_format($product->price, 0, ',', '.'); ?> <span style="font-size: 1.2rem;">đ</span>
                            </div>

                            <div class="seller-card p-3 mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <?php 
                                            $sAvatar = !empty($product->seller_avatar) ? "/PHAMTHANHLONG2280601786/".$product->seller_avatar : "https://ui-avatars.com/api/?name=".urlencode($product->seller_name ?? 'S')."&background=random";
                                        ?>
                                        <img src="<?= $sAvatar ?>" class="seller-avatar me-3" alt="Seller">
                                        <div>
                                            <div class="fw-bold text-dark fs-5"><?= htmlspecialchars($product->seller_name ?? 'Người bán ẩn danh') ?></div>
                                            <div class="small text-success fw-600"><i class="fas fa-user-check me-1"></i> Người bán uy tín</div>
                                        </div>
                                    </div>
                                    <a href="tel:<?= $product->seller_phone ?>" class="btn btn-call px-3 py-2">
                                        <i class="fas fa-phone-alt me-1"></i> GỌI ĐIỆN
                                    </a>
                                </div>
                                <div class="contact-info border-top pt-2">
                                    <div class="contact-item">
                                        <i class="fas fa-phone"></i> <strong>Liên hệ:</strong> <?= htmlspecialchars($product->seller_phone ?? 'Chưa cung cấp') ?>
                                    </div>
                                    <div class="contact-item">
                                        <i class="fas fa-map-marked-alt"></i> <strong>Địa chỉ bán:</strong> <?= htmlspecialchars($product->seller_address ?? $product->location ?? 'Toàn quốc') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="description-box mb-5">
                                <h6 class="fw-bold text-dark mb-2 text-uppercase" style="letter-spacing: 1px;">Mô tả sản phẩm</h6>
                                <p class="text-secondary mb-0" style="white-space: pre-line; line-height: 1.6;">
                                    <?php echo htmlspecialchars($product->description); ?>
                                </p>
                            </div>

                            <div class="d-grid gap-3 d-md-flex align-items-center">
                                <a href="/PHAMTHANHLONG2280601786/product/addToCart/<?php echo $product->id; ?>" class="btn btn-add-cart btn-lg px-5 py-3 flex-grow-1">
                                    <i class="fas fa-cart-plus me-2"></i> THÊM VÀO GIỎ HÀNG
                                </a>
                                
                                <?php if (SessionHelper::isAdmin()): ?>
                                    <a href="/PHAMTHANHLONG2280601786/product/edit/<?php echo $product->id; ?>" class="btn btn-outline-warning btn-lg px-4 py-3" title="Sửa sản phẩm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <div class="row text-center text-muted small">
                                    <div class="col-4">
                                        <i class="fas fa-shipping-fast d-block mb-1 fs-5 text-warning"></i> Giao hàng nhanh
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-shield-alt d-block mb-1 fs-5 text-warning"></i> Bảo mật 100%
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-undo d-block mb-1 fs-5 text-warning"></i> Đổi trả dễ dàng
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>