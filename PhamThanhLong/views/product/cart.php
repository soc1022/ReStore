<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* CSS CŨ GIỮ NGUYÊN */
    .cart-item-row:hover { background-color: #fffdf5; }
    .sticky-top { z-index: 10; }
    .btn-warning { background: #ffba00; border: none; transition: 0.3s; }
    .btn-warning:hover { background: #e6a800; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,186,0,0.3); }
    .swal2-popup { border-radius: 20px !important; font-family: 'Segoe UI', sans-serif !important; }
    
    /* Bổ sung Badge số lượng đẹp hơn */
    .qty-badge { background: #f8f9fa; border: 1px solid #dee2e6; color: #333; font-family: monospace; font-size: 1rem; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-bag me-2 text-warning"></i>Giỏ hàng của bạn</h2>
        <span class="badge bg-dark rounded-pill px-3 py-2"><?= count($_SESSION['cart'] ?? []) ?> Sản phẩm</span>
    </div>
    
    <?php if (!empty($_SESSION['cart'])): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-uppercase small fw-bold" style="letter-spacing: 1px;">
                                    <th class="ps-4 py-3">Sản phẩm</th>
                                    <th>Giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $total = 0; foreach ($_SESSION['cart'] as $id => $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                    // Xử lý link ảnh động
                                    $imgSrc = (strpos($item['image'], 'http') === 0) ? $item['image'] : BASE_URL . '/' . ltrim($item['image'], '/');
                                ?>
                                <tr class="cart-item-row transition">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $imgSrc ?>" 
                                                 class="rounded-3 me-3 border shadow-sm" width="70" height="70" style="object-fit: cover;"
                                                 onerror="this.src='https://via.placeholder.com/70'">
                                            <div>
                                                <div class="fw-bold text-dark mb-0 text-truncate" style="max-width: 200px;">
                                                    <a href="<?= BASE_URL ?>/product/show/<?= $id ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($item['name']); ?></a>
                                                </div>
                                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($item['location']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-secondary"><?= number_format($item['price'], 0, ',', '.'); ?>đ</span></td>
                                    <td class="text-center">
                                        <div class="badge qty-badge px-3 py-2 rounded-pill shadow-sm">x <?= $item['quantity']; ?></div>
                                    </td>
                                    <td><span class="fw-bold text-danger"><?= number_format($subtotal, 0, ',', '.'); ?>đ</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-danger border-0 rounded-circle" 
                                                onclick="confirmDelete('<?= $id ?>', '<?= htmlspecialchars(addslashes($item['name'])) ?>')"
                                                title="Xóa khỏi giỏ">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?= BASE_URL ?>/product" class="text-decoration-none text-dark fw-bold small hover-link">
                        <i class="fas fa-chevron-left me-1 text-warning"></i> Tiếp tục chọn thêm đồ cũ
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 p-4 bg-white sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4 border-bottom pb-2 text-uppercase" style="letter-spacing: 1px;">Tóm tắt đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tạm tính (<?= count($_SESSION['cart']) ?> món):</span>
                        <span class="fw-bold"><?= number_format($total, 0, ',', '.'); ?>đ</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span class="badge bg-success bg-opacity-10 text-success fw-bold">Tính ở bước sau</span>
                    </div>
                    
                    <div class="alert alert-warning border-0 small py-2 mb-3 bg-opacity-10 bg-warning text-dark">
                        <i class="fas fa-info-circle me-1"></i> Miễn phí ship nội thành nếu > 500k
                    </div>
                    
                    <hr class="opacity-10">
                    
                    <div class="d-flex justify-content-between mb-4 align-items-center">
                        <span class="h6 fw-bold mb-0 text-uppercase text-muted">Tổng cộng:</span>
                        <span class="h4 fw-bold text-danger mb-0"><?= number_format($total, 0, ',', '.'); ?>đ</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="<?= BASE_URL ?>/product/checkout" class="btn btn-warning btn-lg fw-bold rounded-pill py-3 shadow-sm text-dark">
                            TIẾN HÀNH THANH TOÁN <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <p class="text-center small text-muted mt-2 mb-0">
                            <i class="fas fa-lock me-1"></i> Giao dịch an toàn & Bảo mật SSL
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0 rounded-4 py-5 text-center bg-white animate__animated animate__fadeIn">
            <div class="py-5">
                <div class="mb-4 d-inline-block p-4 bg-light rounded-circle shadow-sm">
                    <i class="fas fa-shopping-basket fa-4x text-muted opacity-25"></i>
                </div>
                <h4 class="text-dark fw-bold mb-2">Giỏ hàng đang trống!</h4>
                <p class="text-muted mb-4 px-5">Có vẻ như bạn chưa chọn được món đồ cũ ưng ý nào cho mình.</p>
                <a href="<?= BASE_URL ?>/product" class="btn btn-dark fw-bold rounded-pill px-5 py-3 shadow-sm hover-up">
                    DẠO CHỢ MUA SẮM NGAY
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// SweetAlert2 xác nhận xóa (Giữ nguyên logic của bạn)
function confirmDelete(productId, productName) {
    Swal.fire({
        title: 'Bỏ món này?',
        text: 'Bạn muốn xoá "' + productName + '" khỏi giỏ hàng?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffba00',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Đúng, xoá nó!',
        cancelButtonText: 'Giữ lại',
        reverseButtons: true,
        background: '#fff',
        color: '#333'
    }).then((result) => {
        if (result.isConfirmed) {
            // Dùng BASE_URL PHP in ra để đảm bảo đường dẫn chuẩn
            window.location.href = "<?= BASE_URL ?>/product/removeFromCart/" + productId;
        }
    })
}
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>