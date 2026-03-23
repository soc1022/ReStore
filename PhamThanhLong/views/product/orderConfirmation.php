<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<div class="container text-center py-5">
    <div class="card shadow border-0 p-5 mx-auto" style="max-width: 600px; border-radius: 20px;">
        <div class="mb-4 text-success">
            <i class="fas fa-check-circle fa-6x animate__animated animate__zoomIn"></i>
        </div>
        
        <h1 class="fw-bold text-dark mb-3">ĐẶT HÀNG THÀNH CÔNG!</h1>
        
        <p class="text-muted mb-4 px-md-4">
            Cảm ơn bạn đã tin tưởng mua sắm tại <strong>Restore</strong>. Đơn hàng của bạn đã được hệ thống ghi nhận và sẽ được nhân viên liên hệ xác nhận trong thời gian sớm nhất.
        </p>

        <div class="bg-light p-3 rounded-3 mb-4">
            <small class="text-secondary d-block">Mã đơn hàng: <span class="text-dark fw-bold">#<?= time(); ?></span></small>
            <small class="text-secondary">Trạng thái: <span class="badge bg-warning text-dark">Đang xử lý</span></small>
        </div>

        <div class="d-grid gap-2">
            <a href="/PHAMTHANHLONG2280601786/product" class="btn btn-warning btn-lg fw-bold py-3 shadow-sm" style="border-radius: 10px;">
                TIẾP TỤC MUA SẮM
            </a>
            
            <div class="mt-4">
                <p class="mb-1 text-secondary small">Mọi thắc mắc về đơn hàng xin liên hệ</p>
                <a href="tel:17122004" class="text-decoration-none fw-bold text-dark">
                    <i class="fas fa-phone-alt text-warning me-2"></i>Hotline: 1712 2004
                </a>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>