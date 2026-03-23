<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* === 1. GIAO DIỆN CHUNG === */
    body { background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
    
    /* === 2. TABS TRẠNG THÁI === */
    .nav-tabs { border-bottom: 2px solid #e0e0e0; margin-bottom: 25px; display: flex; flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; gap: 10px; padding-bottom: 5px; }
    .nav-tabs::-webkit-scrollbar { height: 4px; }
    .nav-tabs::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
    .nav-tabs .nav-link { 
        border: none; color: #757575; font-weight: 600; padding: 12px 20px; white-space: nowrap; 
        border-radius: 50px; transition: all 0.3s; background: #fff;
    }
    .nav-tabs .nav-link:hover { color: #ffba00; background: #fff9e6; }
    .nav-tabs .nav-link.active { 
        color: #fff; background: linear-gradient(45deg, #ffba00, #ff8800); 
        box-shadow: 0 4px 10px rgba(255, 186, 0, 0.3); 
    }

    /* === 3. CARD ĐƠN HÀNG === */
    .tracking-card { 
        border: none; border-radius: 16px; background: #fff; margin-bottom: 20px; 
        box-shadow: 0 2px 15px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s; overflow: hidden;
    }
    .tracking-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }

    /* Header Card */
    .card-header-custom { 
        padding: 15px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; 
        background: #fafafa; font-size: 0.9rem;
    }
    .order-id { font-weight: 800; color: #333; letter-spacing: 0.5px; }
    .status-badge { display: flex; align-items: center; gap: 6px; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; }
    
    /* Màu trạng thái */
    .text-pending { color: #ff9800; } .bg-soft-pending { background: #fff8e1; color: #ff9800; padding: 5px 12px; border-radius: 30px; }
    .text-shipping { color: #2196f3; } .bg-soft-shipping { background: #e3f2fd; color: #2196f3; padding: 5px 12px; border-radius: 30px; }
    .text-completed { color: #28a745; } .bg-soft-completed { background: #e8f5e9; color: #28a745; padding: 5px 12px; border-radius: 30px; }
    .text-cancelled { color: #dc3545; } .bg-soft-cancelled { background: #fbe9eb; color: #dc3545; padding: 5px 12px; border-radius: 30px; }
    .text-cancel_pending { color: #e91e63; } .bg-soft-cancel_pending { background: #fce4ec; color: #e91e63; padding: 5px 12px; border-radius: 30px; animation: pulse 2s infinite; }
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.7; } 100% { opacity: 1; } }

    /* Body Card */
    .card-body-custom { padding: 20px; cursor: pointer; display: flex; align-items: center; gap: 20px; }
    .product-thumb { 
        width: 80px; height: 80px; object-fit: cover; border-radius: 12px; border: 1px solid #eee; 
        box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s;
    }
    .tracking-card:hover .product-thumb { transform: scale(1.05); }

    /* Footer Card */
    .card-footer-custom { 
        padding: 15px 20px; background: #fff; border-top: 1px dashed #eee; 
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; 
    }
    .total-price { font-size: 1.2rem; color: #d0021b; font-weight: 800; }

    /* Action Buttons */
    .btn-action { 
        border-radius: 50px; padding: 8px 20px; font-weight: 600; font-size: 0.9rem; 
        display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; border: none;
    }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    
    .btn-outline-custom { background: #fff; border: 1px solid #ddd; color: #555; }
    .btn-outline-custom:hover { border-color: #333; color: #333; }
    
    .btn-gold { background: linear-gradient(45deg, #ffba00, #ff8800); color: #fff; }
    .btn-gold:hover { filter: brightness(1.1); color: #fff; }
    
    .btn-danger-custom { background: #ff4757; color: #fff; }
    .btn-success-custom { background: #2ed573; color: #fff; }
    .btn-info-custom { background: #1e90ff; color: #fff; }

    /* Search Bar */
    .search-box { position: relative; max-width: 500px; width: 100%; margin-left: auto; }
    .search-box input { 
        width: 100%; padding: 12px 20px 12px 45px; border-radius: 50px; border: 1px solid #eee; 
        background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.03); outline: none; transition: 0.3s;
    }
    .search-box input:focus { border-color: #ffba00; box-shadow: 0 0 0 4px rgba(255,186,0,0.1); }
    .search-box i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #aaa; }

    @media (max-width: 768px) {
        .card-footer-custom { flex-direction: column; align-items: stretch; text-align: right; }
        .search-box { margin-left: 0; max-width: 100%; margin-bottom: 15px; }
        .btn-action { justify-content: center; width: 100%; margin-bottom: 5px; }
    }
    
    /* CSS cho Rating Stars trong Modal */
    .rating-css select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        cursor: pointer;
    }
</style>

<div class="container py-5">
    
    <div class="row align-items-center mb-4">
        <div class="col-lg-6">
            <h3 class="fw-bold text-dark m-0 d-flex align-items-center">
                <i class="fas fa-box-open text-warning me-3 fs-2"></i> Đơn Hàng Của Tôi
            </h3>
            <?php if(SessionHelper::isAdmin()): ?>
                <a href="<?= BASE_URL ?>/product/adminDashboard" class="text-muted small text-decoration-none mt-1 d-block">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại Dashboard Admin
                </a>
            <?php endif; ?>
        </div>
        <div class="col-lg-6">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="orderSearch" onkeyup="filterOrders()" placeholder="Tìm kiếm theo Tên Shop, ID đơn hàng...">
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs" id="statusTabs">
        <li class="nav-item"><a class="nav-link active" href="#" onclick="filterStatus('all', this)">Tất cả</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="filterStatus('pending', this)">Chờ xác nhận</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="filterStatus('shipping', this)">Đang giao</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="filterStatus('completed', this)">Hoàn thành</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="filterStatus('cancelled', this)">Đã hủy</a></li>
    </ul>

    <?php if(isset($_GET['msg'])): 
        $msg = $_GET['msg'];
        $alertConfig = [
            'shipping' => ['icon'=>'fa-truck', 'text'=>'📦 Đơn hàng đã được chuyển sang trạng thái Đang giao!', 'class'=>'info'],
            'completed' => ['icon'=>'fa-check-circle', 'text'=>'✅ Đơn hàng đã hoàn thành thành công!', 'class'=>'success'],
            'cancel_requested' => ['icon'=>'fa-hourglass-half', 'text'=>'⏳ Yêu cầu hủy đã được gửi. Vui lòng chờ duyệt.', 'class'=>'warning'],
            'cancelled' => ['icon'=>'fa-ban', 'text'=>'🚫 Đơn hàng đã bị hủy.', 'class'=>'danger'],
            'complaint_sent' => ['icon'=>'fa-gavel', 'text'=>'⚖️ Khiếu nại đã gửi. Admin sẽ xem xét.', 'class'=>'danger'],
            
            // Định nghĩa riêng cho lỗi mua lại, nhưng để text rỗng để ko hiện alert thường
            'reorder_fail' => ['icon'=>'', 'text'=>'', 'class'=>''], 
            'default' => ['icon'=>'fa-info-circle', 'text'=>'Thao tác thành công!', 'class'=>'success']
        ];
        $cfg = $alertConfig[$msg] ?? $alertConfig['default'];
        
        // CHỈ HIỆN ALERT NẾU KHÔNG PHẢI LỖI MUA LẠI
        if($msg != 'reorder_fail'):
    ?>
        <div class="alert alert-<?= $cfg['class'] ?> border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInDown d-flex align-items-center">
            <i class="fas <?= $cfg['icon'] ?> me-3 fs-4"></i> <span class="fw-bold"><?= $cfg['text'] ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if($msg == 'reorder_fail'): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // 1. Bật Modal
                var errorModal = new bootstrap.Modal(document.getElementById('reorderFailModal'));
                errorModal.show();
                
                // 2. Xóa param trên URL để F5 không hiện lại
                const url = new URL(window.location);
                url.searchParams.delete('msg');
                window.history.replaceState({}, '', url);
            });
        </script>
        <?php endif; ?>

    <?php endif; ?>

    <div id="orderList">
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <?php 
                    $isBuyer = ($order->user_id == SessionHelper::getUserId());
                    $isAdmin = SessionHelper::isAdmin();
                    
                    // Xử lý hiển thị trạng thái
                    $stLabel = ''; $stClass = ''; $filterTag = '';
                    switch ($order->status) {
                        case 'pending': $stLabel = 'CHỜ XÁC NHẬN'; $stClass = 'bg-soft-pending'; $filterTag = 'pending'; break;
                        case 'shipping': $stLabel = 'ĐANG GIAO HÀNG'; $stClass = 'bg-soft-shipping'; $filterTag = 'shipping'; break;
                        case 'completed': $stLabel = 'HOÀN THÀNH'; $stClass = 'bg-soft-completed'; $filterTag = 'completed'; break;
                        case 'paid_seller': $stLabel = 'HOÀN THÀNH'; $stClass = 'bg-soft-completed'; $filterTag = 'completed'; break;
                        case 'cancelled': $stLabel = 'ĐÃ HỦY'; $stClass = 'bg-soft-cancelled'; $filterTag = 'cancelled'; break;
                        case 'cancel_pending': $stLabel = 'CHỜ DUYỆT HỦY'; $stClass = 'bg-soft-cancel_pending'; $filterTag = 'pending'; break;
                        default: $stLabel = strtoupper($order->status); $stClass = 'bg-light text-muted'; $filterTag = 'all';
                    }
                    
                    // Tính tổng tiền
                    $total = ($order->seller_receive ?? 0) + ($order->platform_fee ?? 0) + ($order->shipping_fee ?? 0);
                ?>

                <div class="tracking-card order-item animate__animated animate__fadeInUp" data-status="<?= $filterTag ?>" data-keyword="<?= strtolower(($order->name ?? '') . ' ' . $order->id) ?>">
                    <div class="card-header-custom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-dark rounded-pill">#<?= $order->id ?></span>
                            <?php if($isAdmin): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-shield-alt"></i> Admin View</span>
                            <?php else: ?>
                                <span class="text-muted fw-bold ms-2">
                                    <i class="fas <?= $isBuyer ? 'fa-store' : 'fa-user' ?>"></i> 
                                    <?= htmlspecialchars($isBuyer ? ($order->seller_phone ?? 'Shop') : ($order->customer_user ?? 'Khách')) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="status-badge <?= $stClass ?>">
                            <?= $stLabel ?>
                        </div>
                    </div>

                    <div class="card-body-custom" onclick="showOrderItems(<?= $order->id ?>)">
                        <img src="https://via.placeholder.com/80?text=IMG" class="product-thumb" id="thumb-<?= $order->id ?>">
                        <div class="flex-grow-1">
                            <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($order->name ?? 'Đơn hàng #' . $order->id) ?></h5>
                            <div class="text-muted small mb-1">
                                <?php if($order->status == 'cancel_pending'): ?>
                                    <span class="text-danger fw-bold"><i class="fas fa-comment"></i> Lý do hủy: "<?= htmlspecialchars($order->cancel_reason ?? 'Không rõ') ?>"</span>
                                <?php else: ?>
                                    <span class="text-success"><i class="fas fa-check-shield"></i> Đảm bảo bởi ReStore</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted"><i class="far fa-clock"></i> <?= date('H:i d/m/Y', strtotime($order->created_at)) ?></small>
                        </div>
                        <div class="text-muted"><i class="fas fa-chevron-right"></i></div>
                    </div>

                    <div class="card-footer-custom">
                        <div>
                            <span class="text-muted small me-1">Tổng tiền:</span>
                            <span class="total-price"><?= number_format($total, 0, ',', '.') ?>đ</span>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <button class="btn-action btn-outline-custom" onclick="showOrderItems(<?= $order->id ?>)">
                                <i class="fas fa-info-circle"></i> Chi tiết
                            </button>

                            <?php if ($isAdmin): ?>
                                
                                <?php if($order->status == 'pending' || $order->status == 'cancel_pending'): ?>
                                    <button class="btn-action btn-success-custom" onclick="confirmAdminAction('approve_cancel', <?= $order->id ?>)">
                                        <i class="fas fa-check"></i> Duyệt Hủy
                                    </button>
                                    <button class="btn-action btn-danger-custom" onclick="promptRejectReason(<?= $order->id ?>)">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                <?php endif; ?>

                                <?php if($order->status == 'pending'): ?>
                                    <button class="btn-action btn-info-custom" onclick="confirmAdminAction('ship', <?= $order->id ?>)">
                                        <i class="fas fa-shipping-fast"></i> Giao hàng
                                    </button>
                                <?php endif; ?>

                                <?php if($order->status == 'shipping'): ?>
                                    <button class="btn-action btn-success-custom" onclick="confirmAdminAction('complete', <?= $order->id ?>)">
                                        <i class="fas fa-check-double"></i> Hoàn thành
                                    </button>
                                <?php endif; ?>

                                <?php if($order->status == 'completed'): ?>
                                    <button class="btn-action btn-gold text-dark fw-bold" onclick="confirmAdminAction('payout', <?= $order->id ?>)">
                                        <i class="fas fa-coins"></i> Giải ngân
                                    </button>
                                <?php endif; ?>

                                <?php if(!in_array($order->status, ['cancelled', 'completed', 'paid_seller'])): ?>
                                    <button class="btn-action btn-outline-custom text-danger border-danger" onclick="confirmAdminAction('force_cancel', <?= $order->id ?>)">
                                        <i class="fas fa-trash-alt"></i> Hủy đơn
                                    </button>
                                <?php endif; ?>

                            <?php elseif ($isBuyer): ?>
                                
                                <?php if ($order->status == 'pending'): ?>
                                    <button class="btn-action btn-outline-custom text-danger" onclick="openCancelModal(<?= $order->id ?>)">
                                        <i class="fas fa-times-circle"></i> Hủy đơn
                                    </button>
                                <?php elseif ($order->status == 'shipping'): ?>
                                    <a href="<?= BASE_URL ?>/product/updateStatus/<?= $order->id ?>/completed" class="btn-action btn-gold">
                                        <i class="fas fa-box-open"></i> Đã nhận hàng
                                    </a>
                                <?php elseif ($order->status == 'completed' || $order->status == 'paid_seller'): ?>
                                    <a href="<?= BASE_URL ?>/product/reOrder/<?= $order->id ?>" class="btn-action btn-gold">
                                        <i class="fas fa-cart-plus"></i> Mua lại
                                    </a>
                                    <button class="btn-action btn-outline-custom" onclick="prepareReview(<?= $order->id ?>)">
                                        <i class="fas fa-star"></i> Đánh giá
                                    </button>
                                <?php endif; ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <script>
                    fetch('<?= BASE_URL ?>/product/orderItems/<?= $order->id ?>')
                        .then(r=>r.json())
                        .then(data=>{
                            if(data && data.length > 0) {
                                let img = data[0].image;
                                if(img && !img.startsWith('http')) img = '<?= BASE_URL ?>/' + img;
                                document.getElementById('thumb-<?= $order->id ?>').src = img || 'https://via.placeholder.com/80?text=No+Img';
                            }
                        });
                </script>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="120" class="mb-3 opacity-50">
                <h5 class="text-muted fw-bold">Chưa có đơn hàng nào</h5>
                <a href="<?= BASE_URL ?>/product" class="btn btn-gold rounded-pill px-4 mt-3 fw-bold">Mua sắm ngay</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="reorderFailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg text-center p-4">
      <div class="modal-body">
        <div class="mb-3 text-danger animate__animated animate__tada">
            <i class="fas fa-exclamation-circle fa-5x" style="color: #ff6b6b;"></i>
        </div>
        
        <h4 class="fw-bold text-dark mb-2">Rất tiếc!</h4>
        
        <p class="text-muted fs-6 mb-4 px-3">
            Các sản phẩm trong đơn hàng cũ đã <strong>bán hết</strong> hoặc <strong>bị ẩn</strong> nên không thể mua lại lúc này.
        </p>
        
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-dark rounded-pill py-2 fw-bold" data-bs-dismiss="modal">
                Đã hiểu, đóng lại
            </button>
            <a href="<?= BASE_URL ?>/product" class="btn btn-outline-danger rounded-pill py-2 fw-bold mt-2">
                Xem sản phẩm khác
            </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="orderItemsModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content rounded-4 border-0 shadow-lg"><div class="modal-header bg-warning bg-gradient text-dark border-0 py-3"><h5 class="modal-title fw-bold"><i class="fas fa-box-open me-2"></i>Chi tiết gói hàng</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body p-4 bg-light" id="orderItemsContent"><div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-warning mb-3"></i><p class="text-muted fw-bold">Đang tải thông tin...</p></div></div></div></div></div>

<div class="modal fade" id="cancelModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form action="<?= BASE_URL ?>/product/submitCancel" method="POST" class="modal-content rounded-4 border-0 shadow-lg"><div class="modal-header bg-danger text-white border-0 py-3"><h5 class="modal-title fw-bold"><i class="fas fa-times-circle me-2"></i>Lý do hủy đơn hàng</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body p-4 bg-light"><input type="hidden" name="order_id" id="cancelOrderId"><div class="mb-3"><label class="form-label fw-bold text-dark">Vui lòng chọn lý do:</label><div class="vstack gap-2"><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r1" value="Thay đổi ý định" checked onchange="document.getElementById('customReason').value=this.value"><label class="form-check-label fw-medium w-100" for="r1">🤔 Thay đổi ý định</label></div><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r2" value="Tìm thấy giá rẻ hơn" onchange="document.getElementById('customReason').value=this.value"><label class="form-check-label fw-medium w-100" for="r2">💸 Tìm thấy giá rẻ hơn</label></div><div class="form-check card p-3 border-0 shadow-sm bg-white"><input class="form-check-input" type="radio" name="reason_option" id="r4" value="" onchange="document.getElementById('customReason').value=''; document.getElementById('customReason').focus()"><label class="form-check-label fw-medium w-100" for="r4">✍️ Lý do khác</label></div></div></div><div class="mb-3"><textarea name="reason" id="customReason" class="form-control shadow-sm" rows="3" required placeholder="Nhập lý do cụ thể..." style="resize: none;">Thay đổi ý định</textarea></div></div><div class="modal-footer border-0 bg-light py-3"><button type="button" class="btn btn-secondary rounded-pill fw-bold" data-bs-dismiss="modal">Đóng</button><button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Gửi yêu cầu Hủy</button></div></form></div></div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= BASE_URL ?>/index.php?controller=product&action=store_review" method="POST">
        <div class="modal-header bg-gradient bg-warning text-dark border-0">
          <h5 class="modal-title fw-bold"><i class="fas fa-star me-2"></i> Đánh Giá Sản Phẩm</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 bg-light">
          <input type="hidden" name="product_id" id="review_product_id" value="">
          
          <div class="text-center mb-3">
             <div id="review_product_name" class="fw-bold mb-2 text-dark"></div>
             <img id="review_product_img" src="" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; display:none;" class="mx-auto shadow-sm">
          </div>

          <div class="mb-3 text-center">
             <label class="form-label fw-bold d-block">Mức độ hài lòng</label>
             <div class="rating-css">
                 <select name="rating" class="form-select w-75 mx-auto text-center fw-bold text-warning border-warning" style="font-size: 1.2rem;">
                     <option value="5" selected>⭐⭐⭐⭐⭐ (Tuyệt vời)</option>
                     <option value="4">⭐⭐⭐⭐ (Tốt)</option>
                     <option value="3">⭐⭐⭐ (Bình thường)</option>
                     <option value="2">⭐⭐ (Tệ)</option>
                     <option value="1">⭐ (Rất tệ)</option>
                 </select>
             </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Viết nhận xét của bạn:</label>
            <textarea name="comment" class="form-control border-0 shadow-sm" rows="4" placeholder="Chất lượng sản phẩm thế nào? Hãy chia sẻ cảm nhận..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-0 bg-light">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Gửi Đánh Giá</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    // [UPDATE] Hàm Xử lý Đánh giá (Tự động lấy Product ID từ đơn hàng)
    function prepareReview(orderId) {
        // Hiện loading
        Swal.fire({
            title: 'Đang tải...',
            didOpen: () => { Swal.showLoading() }
        });

        // Gọi API lấy thông tin đơn hàng để tìm Product ID
        fetch('<?= BASE_URL ?>/product/orderItems/' + orderId)
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data && data.length > 0) {
                    // Lấy sản phẩm đầu tiên trong đơn để đánh giá
                    // (Nếu muốn đánh giá từng món thì cần giao diện phức tạp hơn)
                    let item = data[0]; 
                    
                    document.getElementById('review_product_id').value = item.product_id; // Gán ID
                    document.getElementById('review_product_name').innerText = item.name; // Hiện tên
                    
                    let img = item.image;
                    if(img && !img.startsWith('http')) img = '<?= BASE_URL ?>/' + img;
                    document.getElementById('review_product_img').src = img;
                    document.getElementById('review_product_img').style.display = 'block';

                    // Mở Modal
                    new bootstrap.Modal(document.getElementById('reviewModal')).show();
                } else {
                    Swal.fire('Lỗi', 'Không tìm thấy thông tin sản phẩm!', 'error');
                }
            })
            .catch(err => {
                Swal.close();
                Swal.fire('Lỗi', 'Không thể tải dữ liệu sản phẩm', 'error');
            });
    }

    // 1. Lọc Trạng thái (Tabs)
    function filterStatus(status, element) {
        document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
        element.classList.add('active');
        let items = document.querySelectorAll('.order-item');
        items.forEach(item => {
            if (status === 'all' || item.getAttribute('data-status') === status || (status === 'completed' && item.getAttribute('data-status') === 'paid_seller')) {
                item.style.display = 'block';
                item.classList.add('animate__animated', 'animate__fadeInUp');
            } else {
                item.style.display = 'none';
                item.classList.remove('animate__animated', 'animate__fadeInUp');
            }
        });
    }

    // 2. Tìm kiếm Đơn hàng
    function filterOrders() {
        let input = document.getElementById('orderSearch').value.toLowerCase();
        let items = document.querySelectorAll('.order-item');
        items.forEach(item => {
            let keyword = item.getAttribute('data-keyword');
            item.style.display = keyword.includes(input) ? 'block' : 'none';
        });
    }

    // 3. Hiển thị chi tiết đơn hàng (Modal + Ajax)
    function showOrderItems(id) {
        new bootstrap.Modal(document.getElementById('orderItemsModal')).show();
        fetch('<?= BASE_URL ?>/product/orderItems/' + id).then(r=>r.json()).then(data=>{
            let html = '<div class="vstack gap-3">';
            data.forEach(i => {
                let img = i.image; if(img && !img.startsWith('http')) img = '<?= BASE_URL ?>/' + img;
                html += `
                    <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3 bg-white rounded-3">
                        <img src="${img}" style="width:70px;height:70px;object-fit:cover;border-radius:10px;border:1px solid #eee">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-dark text-truncate">${i.name}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">x<b class="text-dark">${i.quantity}</b></span>
                                <span class="text-danger fw-bold">${new Intl.NumberFormat('vi-VN').format(i.price)}đ</span>
                            </div>
                        </div>
                    </div>`;
            });
            document.getElementById('orderItemsContent').innerHTML = html + '</div>';
        });
    }

    // 4. Modal Hủy Đơn (User)
    function openCancelModal(id) { 
        document.getElementById('cancelOrderId').value = id; 
        new bootstrap.Modal(document.getElementById('cancelModal')).show(); 
    }

    // 5. Admin Actions (SweetAlert2)
    function confirmAdminAction(action, id) {
        let title, text, icon, btnText, btnColor, url;
        
        // Cấu hình từng hành động
        if(action === 'approve_cancel') {
            title = 'Duyệt yêu cầu hủy?'; text = 'Đồng ý hủy đơn hàng này theo yêu cầu của khách?'; icon = 'question'; btnText = 'Đồng ý Hủy'; btnColor = '#28a745';
            url = `<?= BASE_URL ?>/product/adminProcessCancel/${id}/approve`;
        }
        else if(action === 'ship') {
            title = 'Bắt đầu giao hàng?'; text = 'Chuyển trạng thái sang ĐANG GIAO HÀNG?'; icon = 'info'; btnText = 'Xác nhận Giao'; btnColor = '#1e90ff';
            url = `<?= BASE_URL ?>/product/updateStatus/${id}/shipping`;
        }
        else if(action === 'complete') {
            title = 'Xác nhận hoàn thành?'; text = 'Khách đã nhận hàng và thanh toán thành công?'; icon = 'success'; btnText = 'Hoàn thành'; btnColor = '#28a745';
            url = `<?= BASE_URL ?>/product/updateStatus/${id}/completed`;
        }
        else if(action === 'payout') {
            title = 'Xác nhận giải ngân?'; text = 'Bạn đã chuyển khoản tiền hàng cho Shop chưa?'; icon = 'warning'; btnText = 'Đã chuyển tiền'; btnColor = '#ffba00';
            url = `<?= BASE_URL ?>/product/payoutSeller/${id}`;
        }
        else if(action === 'force_cancel') {
            title = 'Hủy đơn hàng?'; text = 'Hành động này không thể hoàn tác!'; icon = 'warning'; btnText = 'Hủy ngay'; btnColor = '#dc3545';
            url = `<?= BASE_URL ?>/product/cancelOrder/${id}`;
        }

        Swal.fire({
            title: title, text: text, icon: icon,
            showCancelButton: true, confirmButtonColor: btnColor, cancelButtonColor: '#6c757d',
            confirmButtonText: btnText, cancelButtonText: 'Không'
        }).then((result) => { if(result.isConfirmed) window.location.href = url; });
    }

    // 6. Admin Từ Chối Hủy (Nhập lý do)
    async function promptRejectReason(id) {
        const { value: reason } = await Swal.fire({
            title: 'Từ chối hủy đơn',
            input: 'textarea',
            inputLabel: 'Nhập lý do từ chối',
            inputPlaceholder: 'VD: Đơn hàng đã được gửi đi...',
            inputAttributes: { 'aria-label': 'Nhập lý do từ chối' },
            showCancelButton: true,
            confirmButtonText: 'Gửi Từ Chối',
            confirmButtonColor: '#dc3545'
        });

        if (reason) {
            window.location.href = `<?= BASE_URL ?>/product/adminProcessCancel/${id}/reject`;
        }
    }
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>