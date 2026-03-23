<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    .add-card { border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); background: #fff; overflow: hidden; }
    .add-header { background: linear-gradient(135deg, #ffba00, #ff8c00); padding: 40px 20px; text-align: center; color: white; }
    
    .form-label { font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #666; letter-spacing: 1px; margin-bottom: 8px; }
    .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 2px solid #f0f0f0; background: #fafafa; font-weight: 500; transition: 0.3s; }
    .form-control:focus, .form-select:focus { border-color: #ffba00; background: #fff; box-shadow: 0 0 0 4px rgba(255,186,0,0.1); }
    
    /* Upload Zone Đẹp */
    .upload-zone { border: 2px dashed #ddd; border-radius: 16px; min-height: 280px; display: flex; align-items: center; justify-content: center; flex-direction: column; cursor: pointer; transition: 0.3s; background: #fff; position: relative; overflow: hidden; }
    .upload-zone:hover { border-color: #ffba00; background: #fffdf5; }
    .upload-icon { font-size: 3rem; color: #ffba00; margin-bottom: 10px; transition: 0.3s; }
    .upload-zone:hover .upload-icon { transform: scale(1.1); }
    #preview-img { position: absolute; width: 100%; height: 100%; object-fit: contain; background: #fff; z-index: 2; display: none; padding: 10px; }
    
    /* VIP Box */
    .vip-box { border: 2px solid #eee; border-radius: 16px; padding: 20px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 15px; }
    .vip-box:hover { border-color: #ffba00; }
    .vip-active { border-color: #ffba00; background: #fffdf5; box-shadow: 0 5px 15px rgba(255,186,0,0.1); }
    .vip-icon { width: 50px; height: 50px; background: #ffba00; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    
    .btn-submit { background: #1a1a1a; color: #fff; border: none; border-radius: 50px; padding: 15px 40px; font-weight: 800; letter-spacing: 1px; width: 100%; transition: 0.3s; }
    .btn-submit:hover { background: #000; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); color: #ffba00; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card add-card animate__animated animate__fadeInUp">
                
                <div class="add-header">
                    <h3 class="fw-bold mb-1"><i class="fas fa-camera me-2"></i>ĐĂNG TIN MỚI</h3>
                    <p class="mb-0 opacity-75 small fw-bold">Tiếp cận hàng ngàn khách hàng trên ReStore</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="<?= BASE_URL ?>/product/store" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label">Hình ảnh sản phẩm (Bắt buộc)</label>
                            <div class="upload-zone" onclick="document.getElementById('fileInput').click()">
                                <img id="preview-img">
                                <div class="text-center" id="upload-content">
                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                    <h6 class="fw-bold text-dark">Nhấn để tải ảnh lên</h6>
                                    <p class="text-muted small mb-0">Hỗ trợ: JPG, PNG, JPEG</p>
                                </div>
                                <input type="file" name="image" id="fileInput" class="d-none" accept="image/*" required onchange="previewFile()">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Tiêu đề tin đăng</label>
                                <input type="text" name="name" class="form-control" placeholder="VD: iPhone 13 Pro Max 256GB Gold..." required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Danh mục</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    <?php if(isset($categories) && !empty($categories)): ?>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Khu vực bán</label>
                                <select name="location" class="form-select" required>
                                    <option value="Toàn quốc">Toàn quốc</option>
                                    <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                                    <option value="Hà Nội">Hà Nội</option>
                                    <option value="Đà Nẵng">Đà Nẵng</option>
                                    <option value="Cần Thơ">Cần Thơ</option>
                                    <option value="Bình Dương">Bình Dương</option>
                                    <option value="Đồng Nai">Đồng Nai</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Giá mong muốn (VNĐ)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-danger fw-bold">₫</span>
                                    <input type="text" name="price" class="form-control border-start-0 text-danger fw-bold fs-5" placeholder="0" required onkeyup="formatCurrency(this)">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Mô tả chi tiết</label>
                                <textarea name="description" class="form-control" rows="5" placeholder="Mô tả tình trạng, xuất xứ, phụ kiện... càng chi tiết càng dễ bán." required></textarea>
                            </div>

                            <div class="col-12 mt-2">
                                <div class="vip-box" id="vipContainer" onclick="toggleVip()">
                                    <div class="vip-icon"><i class="fas fa-crown"></i></div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold text-dark mb-1">Đẩy tin VIP (Nổi bật)</h6>
                                        <p class="text-muted small mb-0">Tin của bạn sẽ luôn hiển thị đầu trang chủ & có khung viền vàng.</p>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input fs-4" type="checkbox" name="is_vip" id="vipCheck" style="cursor: pointer;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane me-2"></i> ĐĂNG TIN NGAY
                            </button>
                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL ?>/product" class="text-muted small fw-bold text-decoration-none">Hủy bỏ</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewFile() {
        const file = document.getElementById('fileInput').files[0];
        const preview = document.getElementById('preview-img');
        const content = document.getElementById('upload-content');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                content.style.opacity = '0';
            }
            reader.readAsDataURL(file);
        }
    }

    function formatCurrency(input) {
        let value = input.value.replace(/\D/g, '');
        if(value) input.value = new Intl.NumberFormat('vi-VN').format(value);
        else input.value = '';
    }

    function toggleVip() {
        const check = document.getElementById('vipCheck');
        const container = document.getElementById('vipContainer');
        
        // Logic đảo ngược nếu click vào container (trừ khi click trực tiếp checkbox)
        if(event.target !== check) {
            check.checked = !check.checked;
        }
        
        if(check.checked) container.classList.add('vip-active');
        else container.classList.remove('vip-active');
    }
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>