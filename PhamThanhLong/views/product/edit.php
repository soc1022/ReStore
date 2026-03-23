<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8"> <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-warning text-dark text-center py-3 rounded-top-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-edit me-2"></i>CHỈNH SỬA SẢN PHẨM</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/product/update" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $product->id; ?>">
                        <input type="hidden" name="existing_image" value="<?= $product->image; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product->name); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Giá (VND)</label>
                                <input type="number" name="price" class="form-control" value="<?= $product->price; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Danh mục</label>
                                <select name="category_id" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat->id; ?>" <?= ($cat->id == $product->category_id) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($cat->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Khu vực</label>
                            <select name="location" class="form-select" required>
                                <?php foreach ($provinces as $province): ?>
                                    <option value="<?= $province ?>" <?= ($province == $product->location) ? 'selected' : '' ?>>
                                        <?= $province ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($product->description); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hình ảnh hiện tại</label>
                            <div class="d-flex align-items-center gap-3">
                                <?php if ($product->image): ?>
                                    <div class="border p-1 rounded">
                                        <img src="<?= BASE_URL . '/' . ltrim($product->image, '/'); ?>" width="80" height="80" style="object-fit: cover;" class="rounded">
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <input type="file" name="image" class="form-control">
                                    <small class="text-muted fst-italic">Bỏ trống nếu không muốn thay đổi ảnh.</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASE_URL ?>/product/myProducts" class="btn btn-secondary px-4 rounded-pill">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm">
                                <i class="fas fa-save me-1"></i> Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>