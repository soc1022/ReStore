<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* CSS Chung */
    body { background-color: #f8f9fa; }
    .product-card { transition: 0.3s; border: 1px solid transparent; background: #fff; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; border-color: #ffba00; }
    .btn-action { width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
    .icon-box { width: 80px; height: 80px; margin: 0 auto; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .sold-label { background: #d0021b; color: #fff; font-weight: 800; padding: 2px 10px; border-radius: 5px; font-size: 11px; }
    .vip-label { background: linear-gradient(45deg, #ffba00, #ff8800); color: #fff; font-weight: 800; padding: 2px 10px; border-radius: 5px; font-size: 11px; }
    
    /* CSS cho Modal Xem chi tiết */
    .view-label { font-weight: bold; color: #6c757d; font-size: 0.9rem; }
    .view-content { font-size: 1rem; color: #212529; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <?php if(SessionHelper::isAdmin()): ?>
                <h2 class="fw-bold text-danger mb-1"><i class="fas fa-user-shield me-2"></i>Quản trị sàn ReStore</h2>
                <p class="text-muted small mb-0">Hệ thống có <b><?= count($products) ?></b> tin đang rao bán</p>
            <?php else: ?>
                <h2 class="fw-bold text-dark mb-1"><i class="fas fa-store me-2 text-warning"></i>Tin đăng của tôi</h2>
                <p class="text-muted small mb-0">Bạn đang rao bán <b><?= count($products) ?></b> sản phẩm</p>
            <?php endif; ?>
        </div>
        
        <?php if(!SessionHelper::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/product/create" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus-circle me-1"></i> Đăng tin mới
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): 
        $msg = $_GET['msg'];
        $alertText = 'Thao tác thành công!';
        if ($msg == 'pending_approval') $alertText = '✅ Đăng tin thành công! Đang chờ duyệt.';
        elseif ($msg == 'updated') $alertText = '✏️ Cập nhật tin thành công.';
        elseif ($msg == 'deleted') $alertText = '🗑️ Đã xóa tin đăng.';
    ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInDown">
            <i class="fas fa-check-circle me-2"></i> <?= $alertText ?>
        </div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="card border-0 shadow-sm rounded-4 py-5 text-center bg-white">
            <div class="py-5">
                <h4 class="text-muted fw-bold mt-3">Chưa có sản phẩm nào</h4>
                <?php if(!SessionHelper::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/product/create" class="btn btn-outline-dark rounded-pill mt-2">Đăng ngay</a>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
                <div class="col-lg-6">
                    <div class="card product-card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="row g-0 h-100">
                            <div class="col-4 overflow-hidden position-relative">
                                <div class="position-absolute top-0 start-0 m-2 d-flex flex-column gap-1" style="z-index: 2;">
                                    <?php if($p->is_vip): ?> <span class="vip-label shadow-sm">VIP</span> <?php endif; ?>
                                    <?php if($p->status == 1): ?> <span class="sold-label shadow-sm">ĐÃ BÁN</span>
                                    <?php elseif($p->status == 2): ?> <span class="badge bg-warning text-dark shadow-sm">Chờ duyệt</span>
                                    <?php elseif($p->status == 3): ?> <span class="badge bg-secondary shadow-sm">Đã ẩn</span>
                                    <?php else: ?> <span class="badge bg-success shadow-sm">Đang bán</span> <?php endif; ?>
                                </div>
                                <img src="<?= BASE_URL . '/' . ltrim($p->image, '/') ?>" class="h-100 w-100" style="object-fit: cover; min-height: 180px;">
                            </div>

                            <div class="col-8">
                                <div class="card-body d-flex flex-column h-100 p-3">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($p->name) ?></h6>
                                    <div class="text-danger fw-bold fs-5 mb-2"><?= number_format($p->price, 0, ',', '.') ?>đ</div>
                                    
                                    <div class="small text-muted mb-3">
                                        <?php if(SessionHelper::isAdmin()): ?>
                                            <div class="text-primary fw-bold small"><i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($p->seller_name ?? 'User') ?></div>
                                        <?php endif; ?>
                                        <i class="fas fa-layer-group me-1 text-warning"></i> <?= htmlspecialchars($p->category_name ?? 'Đồ cũ') ?><br>
                                        <i class="fas fa-map-marker-alt me-1 text-warning"></i> <?= htmlspecialchars($p->location) ?>
                                    </div>

                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                        <div class="d-flex gap-1 flex-wrap">
                                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-2" 
                                                    title="Xem chi tiết"
                                                    onclick='openViewModal(<?php echo json_encode($p); ?>)'>
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <?php if(SessionHelper::isAdmin()): ?>
                                                
                                                <a href="<?= BASE_URL ?>/product/adminToggleVip/<?= $p->id ?>" 
                                                   class="btn btn-sm <?= $p->is_vip ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' ?> fw-bold rounded-pill px-2 shadow-sm"
                                                   title="<?= $p->is_vip ? 'Gỡ VIP' : 'Set VIP' ?>">
                                                    <i class="fas fa-crown"></i>
                                                </a>

                                                <?php if($p->status == 2): // Chờ duyệt ?>
                                                    <button onclick="confirmProductAction('approve', <?= $p->id ?>)" class="btn btn-sm btn-success fw-bold rounded-pill px-2 shadow-sm" title="Duyệt ngay">
                                                        <i class="fas fa-check"></i> Duyệt
                                                    </button>
                                                <?php endif; ?>

                                                <?php if($p->status == 0 || $p->status == 1): // Đang bán/Đã bán ?>
                                                    <button onclick="confirmProductAction('hide', <?= $p->id ?>)" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Ẩn tin">
                                                        <i class="fas fa-eye-slash"></i>
                                                    </button>
                                                <?php elseif($p->status == 3): // Đã ẩn ?>
                                                    <button onclick="confirmProductAction('unhide', <?= $p->id ?>)" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Hiện lại">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                <?php endif; ?>

                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 text-primary" 
                                                        title="Sửa tin"
                                                        onclick='openEditModal(<?php echo json_encode($p); ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <button type="button" class="btn btn-danger btn-action" 
                                                onclick="openDeleteModal(<?= $p->id ?>, '<?= htmlspecialchars(addslashes($p->name)) ?>', <?= SessionHelper::isAdmin() ? 'true' : 'false' ?>)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-info-circle text-info me-2"></i>Chi Tiết Tin Đăng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="position-relative rounded-4 overflow-hidden shadow-sm" style="height: 300px; background: #f0f0f0;">
                            <img id="view_img" src="" class="w-100 h-100" style="object-fit: contain;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4 id="view_name" class="fw-bold text-dark mb-2"></h4>
                        <h3 id="view_price" class="text-danger fw-bold mb-3"></h3>
                        <div class="bg-light p-3 rounded-3 mb-3">
                            <p class="mb-1"><span class="view-label"><i class="fas fa-layer-group me-1"></i>Danh mục:</span> <span id="view_category" class="view-content"></span></p>
                            <p class="mb-1"><span class="view-label"><i class="fas fa-map-marker-alt me-1"></i>Khu vực:</span> <span id="view_location" class="view-content"></span></p>
                            <p class="mb-0"><span class="view-label"><i class="fas fa-calendar-alt me-1"></i>Ngày đăng:</span> <span id="view_date" class="view-content"></span></p>
                        </div>
                        <div class="mb-3">
                            <span class="view-label d-block mb-1">Mô tả chi tiết:</span>
                            <div id="view_desc" class="view-content p-2 border rounded bg-white text-break" style="max-height: 120px; overflow-y: auto;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Chỉnh Sửa Tin Đăng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL ?>/product/update" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Tiêu đề</label>
                                <input type="text" name="name" id="edit_name" class="form-control fw-bold" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="fw-bold small text-muted">Giá bán (VNĐ)</label>
                                    <input type="number" name="price" id="edit_price" class="form-control text-danger fw-bold" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="fw-bold small text-muted">Danh mục</label>
                                    <select name="category_id" id="edit_category" class="form-select" required>
                                        <?php foreach ($categories as $cat): if($cat->id == 'all') continue; ?>
                                            <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Khu vực</label>
                                <select name="location" id="edit_location" class="form-select" required>
                                    <?php foreach ($provinces as $p): ?>
                                        <option value="<?= $p ?>"><?= $p ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small text-muted">Mô tả chi tiết</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-5 text-center">
                            <label class="fw-bold small text-muted mb-2">Hình ảnh sản phẩm</label>
                            <div class="border rounded-3 p-2 bg-light mb-3 position-relative">
                                <img id="edit_img_preview" src="" class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: contain;">
                            </div>
                            <input type="file" name="image" class="form-control form-control-sm mb-2">
                            <small class="text-muted fst-italic d-block">Chọn ảnh mới để thay thế (nếu cần)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">LƯU CẬP NHẬT</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content modal-confirm shadow-lg">
            <div class="modal-body p-4 text-center">
                <div class="icon-box mb-3" style="color: #dc3545; border: 3px solid #dc3545; background: #fff5f5;">
                    <i class="fas fa-trash-alt fa-2x"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Xóa tin đăng?</h4>
                <p class="text-muted small mb-0">Hành động này không thể hoàn tác:</p>
                <p class="fw-bold text-dark italic mt-1" id="del_product_name"></p>
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-light rounded-pill flex-grow-1 border" data-bs-dismiss="modal">HỦY</button>
                    <a href="#" id="btn_confirm_delete" class="btn btn-danger rounded-pill flex-grow-1 fw-bold">XÁC NHẬN</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Xem
    function openViewModal(product) {
        document.getElementById('view_name').innerText = product.name;
        document.getElementById('view_price').innerText = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(product.price);
        document.getElementById('view_desc').innerText = product.description;
        document.getElementById('view_category').innerText = product.category_name || 'Đồ cũ';
        document.getElementById('view_location').innerText = product.location;
        document.getElementById('view_date').innerText = new Date(product.created_at).toLocaleDateString('vi-VN');
        
        let imgUrl = "<?= BASE_URL ?>/" + (product.image.startsWith('/') ? product.image.substring(1) : product.image);
        document.getElementById('view_img').src = imgUrl;
        
        new bootstrap.Modal(document.getElementById('viewModal')).show();
    }

    // 2. Sửa
    function openEditModal(product) {
        document.getElementById('edit_id').value = product.id;
        document.getElementById('edit_name').value = product.name;
        document.getElementById('edit_price').value = product.price;
        document.getElementById('edit_description').value = product.description;
        document.getElementById('edit_category').value = product.category_id;
        document.getElementById('edit_location').value = product.location;
        
        let imgUrl = "<?= BASE_URL ?>/" + (product.image.startsWith('/') ? product.image.substring(1) : product.image);
        document.getElementById('edit_img_preview').src = imgUrl;

        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    // 3. Xóa
    function openDeleteModal(id, name, isAdmin) {
        document.getElementById('del_product_name').innerText = name;
        let action = isAdmin ? "adminDeleteProduct" : "delete";
        document.getElementById('btn_confirm_delete').href = "<?= BASE_URL ?>/product/" + action + "/" + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    // 4. Admin (Duyệt/Ẩn)
    function confirmProductAction(action, id) {
        let title, text, btnColor, url;
        
        if(action === 'approve') { 
            title = 'Duyệt tin đăng này?'; text = 'Tin sẽ được hiển thị công khai.'; btnColor = '#28a745'; 
            url = `<?= BASE_URL ?>/product/adminApproveProduct/${id}`; 
        }
        else if(action === 'hide') { 
            title = 'Ẩn tin đăng?'; text = 'Khách sẽ không thấy tin này nữa.'; btnColor = '#ffc107'; 
            url = `<?= BASE_URL ?>/product/adminHideProduct/${id}`; 
        }
        else if(action === 'unhide') { 
            title = 'Hiện lại tin?'; text = 'Tin sẽ công khai trở lại.'; btnColor = '#17a2b8'; 
            url = `<?= BASE_URL ?>/product/adminUnhideProduct/${id}`; 
        }

        Swal.fire({
            title: title, text: text, icon: 'question',
            showCancelButton: true, confirmButtonColor: btnColor, cancelButtonColor: '#6c757d',
            confirmButtonText: 'Đồng ý'
        }).then((result) => { if(result.isConfirmed) window.location.href = url; });
    }
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>