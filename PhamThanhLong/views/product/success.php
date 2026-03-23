<?php 
// Đảm bảo đường dẫn include đúng với cấu trúc thư mục của bạn
include 'PhamThanhLong/views/shares/header.php'; 

// Lấy dữ liệu từ URL (Do Controller truyền sang)
$order_id = htmlspecialchars($_GET['orderid'] ?? 'RE-'.time());
$amount = isset($_GET['amount']) ? (int)$_GET['amount'] : 0; 

// Tính toán hiển thị (chỉ để hiển thị cho đẹp, không ảnh hưởng Database)
$platform_fee = $amount * 0.05; // Phí sàn 5%
$seller_receive = $amount - $platform_fee; // Người bán nhận
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* --- SUCCESS LUXURY THEME --- */
    :root { --restore-yellow: #ffba00; --restore-dark: #1a1a1a; --restore-green: #28a745; }
    
    body { background-color: #f8f9fa; }
    
    .success-card { border-radius: 40px; border: none; background: #fff; position: relative; overflow: hidden; }
    
    /* Hóa đơn Răng Cưa */
    .bill-box { 
        background: #fafafa; border: 2px dashed #ddd; border-radius: 25px; 
        position: relative; box-shadow: inset 0 0 15px rgba(0,0,0,0.02);
    }
    .bill-item { display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 12px; }
    
    /* Tạo hiệu ứng răng cưa dưới đáy hóa đơn */
    .sawtooth-bottom { 
        position: absolute; bottom: -10px; left: 0; width: 100%; height: 10px; 
        background-image: linear-gradient(135deg, transparent 50%, #fafafa 50%), 
                          linear-gradient(225deg, transparent 50%, #fafafa 50%); 
        background-size: 15px 15px; background-repeat: repeat-x; 
    }

    /* Thẻ Chứng Nhận An Toàn */
    .certificate-box { 
        background: linear-gradient(145deg, #111, #222); border-radius: 30px; 
        color: #fff; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center;
        position: relative; border: 1px solid rgba(255,186,0,0.2); overflow: hidden;
    }
    .cert-icon {
        font-size: 4rem; 
        background: linear-gradient(45deg, #ffba00, #fff);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 0 15px rgba(255,186,0,0.5));
    }
    .trust-badge {
        position: absolute; top: 20px; right: 20px;
        background: var(--restore-yellow); color: #000; font-size: 0.65rem;
        font-weight: 900; padding: 5px 12px; border-radius: 50px;
    }
    
    /* Hiệu ứng Shine lấp lánh quét qua thẻ */
    .certificate-box::after {
        content: ''; position: absolute; top: -100%; left: -100%; width: 300%; height: 300%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.08), transparent);
        transform: rotate(45deg); animation: peakShine 6s infinite;
    }
    @keyframes peakShine { 0% { left: -150%; } 100% { left: 150%; } }

    /* Nút bấm Custom */
    .btn-peak-primary { 
        background: var(--restore-yellow); color: #000; border-radius: 50px; 
        font-weight: 800; padding: 15px 40px; transition: 0.3s; border: none; letter-spacing: 1px;
    }
    .btn-peak-primary:hover { 
        transform: translateY(-5px); box-shadow: 0 15px 30px rgba(255,186,0,0.4); color: #000;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-11">
            <div class="card success-card shadow-lg p-4 p-lg-5 animate__animated animate__fadeInUp">
                
                <div class="text-center mb-5">
                    <div class="d-inline-block p-4 bg-success bg-opacity-10 rounded-circle mb-3">
                        <i class="fas fa-check-double fa-3x text-success animate__animated animate__bounceIn animate__delay-1s"></i>
                    </div>
                    <h1 class="fw-bold text-dark display-5 mb-0" style="letter-spacing: -1px;">THANH TOÁN THÀNH CÔNG</h1>
                    <p class="text-muted fw-bold text-uppercase small mt-2" style="letter-spacing: 2px;">Mã giao dịch điện tử hệ thống ReStore</p>
                </div>

                <div class="row g-5 mb-5 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="bill-box p-4 p-md-5 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                <h5 class="fw-bold mb-0">HÓA ĐƠN #<?= $order_id ?></h5>
                                <span class="badge bg-dark rounded-pill">VERIFIED</span>
                            </div>
                            
                            <div class="bill-item text-muted">
                                <span>Phí vận chuyển (Ước tính):</span>
                                <span>Theo lộ trình</span>
                            </div>
                            <div class="bill-item text-muted">
                                <span>Trạng thái:</span>
                                <span class="text-success fw-bold">Đã xử lý an toàn</span>
                            </div>
                            <div class="bill-item border-top pt-3 mt-3">
                                <span class="h5 fw-bold text-dark">TỔNG THANH TOÁN:</span>
                                <span class="h4 fw-bold text-danger"><?= number_format($amount, 0, ',', '.') ?>đ</span>
                            </div>

                            <div class="mt-5 pt-4 border-top border-secondary border-opacity-10">
                                <div class="small fw-bold text-muted text-uppercase mb-3">
                                    <i class="fas fa-info-circle me-2 text-warning"></i>Cấu trúc dòng tiền (Phí sàn 5%)
                                </div>
                                <div class="bill-item opacity-75">
                                    <span>Phí bảo đảm sàn (5%):</span>
                                    <span><?= number_format($platform_fee, 0, ',', '.') ?>đ</span>
                                </div>
                                <div class="bill-item">
                                    <span class="text-success fw-bold">Người bán thực nhận:</span>
                                    <span class="text-success fw-bold"><?= number_format($seller_receive, 0, ',', '.') ?>đ</span>
                                </div>
                            </div>
                            <div class="sawtooth-bottom"></div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="certificate-box p-5 shadow-sm text-center">
                            <span class="trust-badge">SAFE TRANSACTION</span>
                            
                            <div class="cert-icon mb-4 animate__animated animate__pulse animate__infinite animate__slow">
                                <i class="fas fa-shield-check"></i>
                            </div>
                            
                            <h3 class="fw-bold mb-2">BẢO HIỂM RESTORE</h3>
                            <p class="px-md-4 opacity-75 small mb-4">
                                Khoản tiền này đã được chúng tôi <b>tạm giữ</b> an toàn. 
                                Chúng tôi chỉ giải ngân cho người bán khi bạn xác nhận <b>Đã nhận được hàng</b> và không có khiếu nại.
                            </p>

                            <div class="d-flex gap-4 mt-3 justify-content-center">
                                <div class="text-center">
                                    <i class="fas fa-user-shield text-warning fa-2x mb-2"></i>
                                    <div class="smaller fw-bold" style="font-size: 0.65rem;">BẢO MẬT</div>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-history text-warning fa-2x mb-2"></i>
                                    <div class="smaller fw-bold" style="font-size: 0.65rem;">24/7 HỖ TRỢ</div>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-money-bill-wave text-warning fa-2x mb-2"></i>
                                    <div class="smaller fw-bold" style="font-size: 0.65rem;">HOÀN TIỀN</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-3 d-md-flex justify-content-center pt-2">
                    <a href="<?= BASE_URL ?>/product/tracking" class="btn btn-peak-primary btn-lg text-uppercase">
                        <i class="fas fa-shipping-fast me-2"></i>THEO DÕI ĐƠN HÀNG
                    </a>
                    <a href="<?= BASE_URL ?>/product" class="btn btn-outline-dark btn-lg px-5 rounded-pill fw-bold">
                        TIẾP TỤC MUA SẮM
                    </a>
                </div>

                <div class="text-center mt-5">
                    <p class="small text-muted mb-0">Hệ thống ReStore - Bảo vệ quyền lợi người mua và người bán đồ cũ.</p>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>