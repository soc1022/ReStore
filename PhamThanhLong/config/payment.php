<?php
/**
 * CẤU HÌNH TÍCH HỢP THANH TOÁN - RESTORE SYSTEM
 * Phát triển bởi: PHAM THANH LONG
 */

// Mã API định danh ngân hàng của bạn
define('PAYMENT_API_KEY', '96247LONGP12');

// Client ID thường là mã đối tác (Nếu bạn chưa có mã riêng, có thể để tạm mã API)
define('PAYMENT_CLIENT_ID', '96247LONGP12');

// Checksum Key dùng để mã hóa bảo mật giao dịch (Thường là chuỗi ký tự dài)
// Bạn nên lấy mã này từ trang quản trị cổng thanh toán của mình
define('PAYMENT_CHECKSUM_KEY', 'LONG_PHAM_RESTORE_SECURE_KEY_2024');

// Đường dẫn nhận phản hồi khi thanh toán thành công/thất bại
define('PAYMENT_RETURN_URL', 'http://localhost/PHAMTHANHLONG2280601786/payment/success');
define('PAYMENT_CANCEL_URL', 'http://localhost/PHAMTHANHLONG2280601786/payment/cancel');