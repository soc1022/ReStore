-- 1. Tạo cơ sở dữ liệu và sử dụng nó
CREATE DATABASE IF NOT EXISTS myshop;
USE myshop;

-- 2. Tạo bảng danh mục sản phẩm (Category)
-- Dùng để phân loại: Điện thoại, Laptop, Phụ kiện...
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tạo bảng sản phẩm (Product)
-- Lưu trữ thông tin chi tiết, giá cả và hình ảnh sản phẩm
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tạo bảng tài khoản người dùng (Account)
-- Phân quyền 'admin' để quản lý và 'user' để mua hàng
CREATE TABLE IF NOT EXISTS account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    fullname VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tạo bảng đơn hàng (Orders)
-- Lưu thông tin người nhận khi thanh toán
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tạo bảng chi tiết đơn hàng (Order Details)
-- Liên kết đơn hàng với các sản phẩm cụ thể
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================================
-- CHÈN DỮ LIỆU MẪU ĐỂ KIỂM TRA WEB
-- ==========================================================

-- Chèn danh mục [cite: 1040, 1041, 1042, 1044]
INSERT INTO category (name, description) VALUES
('Điện thoại', 'Danh mục các loại điện thoại thông minh'),
('Laptop', 'Danh mục các loại máy tính xách tay'),
('Phụ kiện', 'Danh mục các loại linh kiện, phụ kiện');

-- Chèn sản phẩm mẫu [cite: 1594]
INSERT INTO product (name, description, price, category_id, image) VALUES
('Laptop Hutech', 'Laptop cấu hình cao dành cho sinh viên', 15000000, 2, 'uploads/laptop.jpg'),
('iPhone 15', 'Điện thoại Apple mới nhất', 22000000, 1, 'uploads/iphone15.jpg');