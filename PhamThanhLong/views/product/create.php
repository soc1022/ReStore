<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-warning p-4 text-center">
                    <h4 class="fw-bold text-dark m-0"><i class="fas fa-edit me-2"></i>ĐĂNG TIN RAO BÁN</h4>
                </div>
                <div class="card-body p-5">
                    <form action="<?= BASE_URL ?>/product/store" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tên món đồ cần bán</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill px-4" placeholder="Ví dụ: iPhone 12 Pro Max 128GB..." required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Danh mục</label>
                                <select name="category" class="form-select form-select-lg rounded-pill px-4" required>
                                    <option value="">Chọn danh mục</option>
                                    <option value="Điện tử">Điện tử (Điện thoại, Laptop...)</option>
                                    <option value="Xe cộ">Xe cộ (Xe máy, Ô tô...)</option>
                                    <option value="Thời trang">Thời trang & Phụ kiện</option>
                                    <option value="Nội thất">Nội thất & Gia dụng</option>
                                    <option value="Giải trí">Sở thích & Giải trí</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Giá mong muốn (VNĐ)</label>
                                <input type="number" name="price" class="form-control form-control-lg rounded-pill px-4" placeholder="Nhập giá bán..." required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Hình ảnh sản phẩm</label>
                            <input type="file" name="image" class="form-control rounded-pill px-4" accept="image/*" required>
                            <div class="form-text ms-3"><i class="fas fa-info-circle"></i> Hãy chọn ảnh rõ nét để bán nhanh hơn.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control rounded-4 p-4" rows="5" placeholder="Mô tả tình trạng, xuất xứ, thời gian đã sử dụng..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill fw-bold">
                                <i class="fas fa-paper-plane me-2"></i> ĐĂNG NGAY
                            </button>
                            <a href="<?= BASE_URL ?>/product/index" class="btn btn-light btn-lg rounded-pill fw-bold text-muted">Hủy bỏ</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>