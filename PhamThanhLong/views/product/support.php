<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    .support-card { transition: 0.3s; border: none; }
    .support-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
    .step-number { width: 35px; height: 35px; background: #ffba00; color: #fff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px; }
    .section-icon { font-size: 2.5rem; margin-bottom: 20px; display: block; }
    .line-height-lg li { margin-bottom: 15px; list-style: none; position: relative; padding-left: 5px; }
    #dangtin, #thanhtoan, #trahang, #antoan { scroll-margin-top: 100px; }
    .bg-gradient-dark { background: linear-gradient(135deg, #222 0%, #444 100%); }
</style>

<div class="container py-5">
    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <h1 class="fw-bold display-5">Trung Tâm Hỗ Trợ <span class="text-warning">ReStore</span></h1>
        <p class="text-muted">Chúng tôi luôn đồng hành cùng bạn trong mọi giao dịch</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <section id="dangtin" class="mb-5">
                <div class="card support-card shadow-sm rounded-4 p-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-edit section-icon text-warning"></i>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold border-bottom pb-2">Quy trình đăng tin bán đồ cũ</h4>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <ul class="line-height-lg p-0">
                                        <li><span class="step-number">1</span> Đăng nhập tài khoản ReStore cá nhân.</li>
                                        <li><span class="step-number">2</span> Nhấn nút <b>"ĐĂNG TIN"</b> màu đen trên menu.</li>
                                        <li><span class="step-number">3</span> Chụp ít nhất 3 ảnh thật của sản phẩm.</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="line-height-lg p-0">
                                        <li><span class="step-number">4</span> Mô tả chi tiết tình trạng và địa chỉ giao hàng.</li>
                                        <li><span class="step-number">5</span> Nhấn <b>"Hoàn tất"</b> để tin được duyệt tự động.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="thanhtoan" class="mb-5">
                <div class="card support-card shadow-sm rounded-4 p-4 border-start border-success border-5">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-shield-check section-icon text-success"></i>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold border-bottom pb-2">Thanh toán đảm bảo qua VietQR</h4>
                            <p class="mt-3">Để bảo vệ người mua, ReStore áp dụng cơ chế <b>Tạm giữ tiền (Escrow)</b>:</p>
                            <div class="bg-light p-3 rounded-3 mb-3">
                                <i class="fas fa-info-circle text-success me-2"></i>
                                Khi bạn quét mã VietQR, tiền sẽ được Admin sàn giữ lại. Chỉ khi bạn xác nhận đã nhận hàng thành công, chúng tôi mới giải ngân cho người bán.
                            </div>
                            <p class="small text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Tuyệt đối không chuyển khoản trực tiếp cho người bán để tránh bị lừa đảo!</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="trahang" class="mb-5">
                <div class="card support-card shadow-sm rounded-4 p-4 border-start border-primary border-5">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-undo-alt section-icon text-primary"></i>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold border-bottom pb-2">Chính sách trả hàng & Hoàn tiền</h4>
                            <p class="mt-3">Khách hàng có quyền yêu cầu hoàn tiền 100% nếu:</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="small"><i class="fas fa-check-circle text-primary me-2"></i> Sản phẩm lỗi, không đúng mô tả.</p>
                                    <p class="small"><i class="fas fa-check-circle text-primary me-2"></i> Hàng giả, hàng nhái kém chất lượng.</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="small"><i class="fas fa-check-circle text-primary me-2"></i> Bị bể vỡ trong quá trình vận chuyển.</p>
                                    <p class="small"><i class="fas fa-check-circle text-primary me-2"></i> Người bán gửi sai loại hàng đã đặt.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="antoan" class="mb-5">
                <div class="card support-card shadow-sm rounded-4 p-4 bg-gradient-dark text-white">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-user-secret section-icon text-warning"></i>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold border-bottom border-secondary pb-2">Mẹo mua bán đồ cũ an toàn</h4>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <p class="small"><i class="fas fa-lightbulb text-warning me-2"></i> Xem kỹ đánh giá người bán trước khi mua.</p>
                                    <p class="small"><i class="fas fa-lightbulb text-warning me-2"></i> Kiểm tra tình trạng pin/máy với đồ điện tử.</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="small"><i class="fas fa-lightbulb text-warning me-2"></i> Nên gặp mặt trực tiếp nếu giá trị lớn.</p>
                                    <p class="small"><i class="fas fa-lightbulb text-warning me-2"></i> Sử dụng nút <b>"Báo cáo"</b> nếu thấy tin ảo.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>