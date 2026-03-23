<?php
/**
 * CONFIGURATION - RESTORE SYSTEM
 * Developed by: PHAM THANH LONG
 */

// 1. Cấu hình đường dẫn cơ sở (Base URL)
define('BASE_URL', 'http://localhost/PHAMTHANHLONG2280601786/');

// 2. Cấu hình Database (Kết nối kho hàng)
define('DB_HOST', 'localhost');
define('DB_NAME', 'phamthanhlong'); // Tên database của bạn
define('DB_USER', 'root');
define('DB_PASS', '');

// 3. Cấu hình Gemini AI Key (Để Chatbot hoạt động)
// Thay chuỗi AIzaSy... bằng Key thật của bạn từ Google AI Studio
define('GEMINI_API_KEY', 'AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX');

// 4. Các thiết lập hệ thống khác
define('APP_NAME', 'RESTORE - Đồ cũ giá tốt');
define('DEFAULT_AVATAR', 'uploads/avatars/default.png');