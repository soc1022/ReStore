<?php
/**
 * ProductModel.php - PHIÊN BẢN FINAL (FULL TÍNH NĂNG)
 * Hỗ trợ: Quản lý Sản phẩm, Đơn hàng, Dòng tiền, Thống kê, Địa chỉ, Khiếu nại, Đánh giá.
 */

class ProductModel {
    private $conn;
    private $table_name = "product"; 

    public function __construct($db) {
        $this->conn = $db;
    }

    // [Helper] Hàm lấy kết nối DB để dùng trực tiếp trong View (nếu cần gấp)
    public function getDb() {
        return $this->conn;
    }

    // ==================================================
    // 1. QUẢN LÝ SẢN PHẨM (PRODUCT)
    // ==================================================

    public function getProducts() {
        // Ưu tiên tin VIP, sau đó đến tin mới nhất
        $query = "SELECT p.*, c.name as category_name, u.username as seller_name, u.avatar as seller_avatar 
                  FROM {$this->table_name} p 
                  LEFT JOIN category c ON p.category_id = c.id 
                  LEFT JOIN account u ON p.user_id = u.id
                  -- Chỉ hiện sản phẩm ĐANG BÁN (status=0) hoặc CHỜ DUYỆT (cho admin xem)
                  WHERE p.status = 0
                  ORDER BY p.is_vip DESC, p.created_at DESC";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Hàm lấy danh sách sản phẩm cho Admin (Bao gồm cả Chờ duyệt, Ẩn...)
    public function getAllProductsForAdmin() {
        $query = "SELECT p.*, c.name as category_name, u.fullname as seller_name 
                  FROM {$this->table_name} p 
                  LEFT JOIN category c ON p.category_id = c.id 
                  LEFT JOIN account u ON p.user_id = u.id
                  ORDER BY (p.status = 2) DESC, p.created_at DESC LIMIT 50";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getProductById($id) {
        $query = "SELECT p.*, c.name as category_name, u.fullname as seller_name, u.username as seller_username, 
                         u.id as seller_id, u.phone as seller_phone, u.email as seller_email, u.avatar as seller_avatar
                  FROM {$this->table_name} p 
                  LEFT JOIN category c ON p.category_id = c.id 
                  LEFT JOIN account u ON p.user_id = u.id
                  WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getProductsByUserId($user_id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table_name} p 
                  LEFT JOIN category c ON p.category_id = c.id 
                  WHERE p.user_id = :uid 
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function addProduct($name, $description, $price, $category_id, $image, $location, $user_id, $is_vip = 0) {
        // Mặc định status = 2 (Chờ duyệt) nếu muốn quy trình chặt chẽ
        // Ở đây để status = 0 (Hiện luôn) cho tiện test, Admin có thể ẩn sau
        $status = 0; 
        
        $query = "INSERT INTO {$this->table_name} (name, description, price, category_id, image, location, user_id, is_vip, status, created_at) 
                  VALUES (:name, :description, :price, :category_id, :image, :location, :user_id, :is_vip, :status, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':name' => $name, 
            ':description' => $description, 
            ':price' => $price, 
            ':category_id' => $category_id, 
            ':image' => $image, 
            ':location' => $location, 
            ':user_id' => $user_id, 
            ':is_vip' => $is_vip,
            ':status' => $status
        ]);
        return $this->conn->lastInsertId();
    }

    // [NEW] Cập nhật thông tin sản phẩm (Dùng cho chức năng Sửa tin)
    public function updateProduct($id, $name, $description, $price, $category_id, $image, $location) {
        $query = "UPDATE {$this->table_name} 
                  SET name = :name, description = :description, price = :price, 
                      category_id = :category_id, image = :image, location = :location 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':category_id' => $category_id,
            ':image' => $image,
            ':location' => $location,
            ':id' => $id
        ]);
    }

    // Cập nhật trạng thái sản phẩm (Duyệt/Ẩn/Bán)
    public function updateProductStatus($id, $status) {
        $sql = "UPDATE {$this->table_name} SET status = :status WHERE id = :id";
        return $this->conn->prepare($sql)->execute([':status' => $status, ':id' => $id]);
    }

    // Xóa sản phẩm (Admin Only)
    public function deleteProduct($id) {
        try {
            $this->conn->beginTransaction();
            // Xóa chi tiết đơn hàng liên quan trước (để tránh lỗi khóa ngoại)
            $this->conn->prepare("DELETE FROM order_details WHERE product_id = :id")->execute([':id' => $id]);
            // Xóa sản phẩm
            $this->conn->prepare("DELETE FROM {$this->table_name} WHERE id = :id")->execute([':id' => $id]);
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function markAsSold($id) {
        return $this->conn->prepare("UPDATE {$this->table_name} SET status = 1 WHERE id = :id")->execute([':id' => $id]);
    }

    // ==================================================
    // 2. QUẢN LÝ ĐƠN HÀNG (ORDERS) & DÒNG TIỀN
    // ==================================================

    // Alias cho AdminController
    public function getAllOrders() {
        return $this->getAllOrdersWithSellerPhone();
    }

    public function getAllOrdersWithSellerPhone() {
        // Query phức tạp để lấy cả thông tin người mua và SĐT người bán
        $query = "SELECT o.*, u.username as customer_user, u.fullname as customer_name,
                  (SELECT acc.phone FROM account acc 
                   JOIN product prod ON prod.user_id = acc.id 
                   JOIN order_details odet ON odet.product_id = prod.id 
                   WHERE odet.order_id = o.id LIMIT 1) as seller_phone
                  FROM orders o 
                  LEFT JOIN account u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getOrdersByUser($user_id) {
        $query = "SELECT o.*, 
                  (SELECT u.phone FROM account u 
                   JOIN product p ON p.user_id = u.id 
                   JOIN order_details od ON od.product_id = p.id 
                   WHERE od.order_id = o.id LIMIT 1) as seller_phone
                  FROM orders o 
                  WHERE o.user_id = :uid 
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getSalesOrders($user_id) {
        // Lấy các đơn hàng mà người dùng này là NGƯỜI BÁN
        $query = "SELECT o.*, u.username as customer_user, u.phone as customer_phone, u.fullname as customer_name
                  FROM orders o
                  JOIN order_details od ON o.id = od.order_id
                  JOIN product p ON od.product_id = p.id
                  JOIN account u ON o.user_id = u.id
                  WHERE p.user_id = :uid
                  GROUP BY o.id
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function isOrderSeller($order_id, $user_id) {
        $query = "SELECT COUNT(*) FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = ? AND p.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$order_id, $user_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getOrderById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updateOrderStatus($order_id, $status, $reason = null) {
        $query = "UPDATE orders SET status = :status, updated_at = NOW()";
        $params = [':status' => $status, ':id' => $order_id];
        if ($reason) {
            $query .= ", cancel_reason = :reason";
            $params[':reason'] = $reason;
        }
        $query .= " WHERE id = :id";
        return $this->conn->prepare($query)->execute($params);
    }

    // Xóa đơn hàng (Admin)
    public function deleteOrder($id) {
        try {
            $this->conn->beginTransaction();
            $this->conn->prepare("DELETE FROM order_details WHERE order_id = :id")->execute([':id' => $id]);
            $this->conn->prepare("DELETE FROM orders WHERE id = :id")->execute([':id' => $id]);
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getOrderItems($order_id) {
        $query = "SELECT od.*, p.name, p.image, p.price as current_price 
                  FROM order_details od 
                  JOIN product p ON od.product_id = p.id 
                  WHERE od.order_id = :oid";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute([':oid' => $order_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // --- QUẢN LÝ ĐỊA CHỈ (USER ADDRESSES) ---
    public function getUserAddresses($user_id) {
        $query = "SELECT * FROM user_addresses WHERE user_id = :uid ORDER BY is_default DESC, id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function saveUserAddress($data) {
        if (isset($data['is_default']) && $data['is_default'] == 1) {
            // Reset default cũ
            $this->conn->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?")->execute([$data['user_id']]);
        }
        $query = "INSERT INTO user_addresses (user_id, fullname, phone, province, detail_address, is_default) 
                  VALUES (:uid, :name, :phone, :province, :detail, :def)";
        return $this->conn->prepare($query)->execute([
            ':uid' => $data['user_id'], ':name' => $data['fullname'], ':phone' => $data['phone'], 
            ':province' => $data['province'], ':detail' => $data['detail'], ':def' => $data['is_default']
        ]);
    }

    // ==================================================
    // 3. THỐNG KÊ DOANH THU (CHART DATA)
    // ==================================================

    public function getRevenueByDay() {
        // Thống kê 7 ngày gần nhất (Chỉ tính đơn đã hoàn thành/đã trả tiền)
        $query = "SELECT DATE_FORMAT(created_at, '%d/%m') as label, SUM(platform_fee) as total 
                  FROM orders 
                  WHERE status IN ('paid_seller', 'completed') 
                  GROUP BY label, DATE(created_at) 
                  ORDER BY DATE(created_at) ASC LIMIT 7";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByMonth() {
        $query = "SELECT DATE_FORMAT(created_at, '%m/%Y') as label, SUM(platform_fee) as total 
                  FROM orders 
                  WHERE status IN ('paid_seller', 'completed') 
                  GROUP BY label, YEAR(created_at), MONTH(created_at) 
                  ORDER BY YEAR(created_at) ASC, MONTH(created_at) ASC LIMIT 12";
        $stmt = $this->conn->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==================================================
    // 4. TÌM KIẾM & TIỆN ÍCH (ĐÃ SỬA LỖI)
    // ==================================================

   public function searchProducts($keyword, $categoryId, $location) {
        // SQL cơ bản: Chỉ tìm sản phẩm ĐANG BÁN (status = 0)
        $sql = "SELECT * FROM product WHERE status = 0";
        $params = [];

        // 1. Lọc theo TỪ KHÓA
        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :keyword OR description LIKE :keyword)";
            $params[':keyword'] = "%" . $keyword . "%";
        }

        // 2. Lọc theo DANH MỤC
        if ($categoryId !== 'all' && is_numeric($categoryId)) {
            $sql .= " AND category_id = :catId";
            $params[':catId'] = $categoryId;
        }

        // 3. Lọc theo KHU VỰC
        if ($location !== 'Toàn quốc' && !empty($location)) {
             $sql .= " AND location LIKE :location";
             $params[':location'] = "%" . $location . "%";
        }

        $sql .= " ORDER BY created_at DESC";

        try {
            // Đã fix: Dùng đúng biến $this->conn
            $stmt = $this->conn->prepare($sql); 
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function sendOrderComplaint($order_id, $user_id, $reason) {
        $query = "INSERT INTO order_complaints (order_id, user_id, reason, status, created_at) VALUES (:oid, :uid, :reason, 'pending', NOW())";
        // Đồng thời cập nhật trạng thái đơn hàng thành 'complaint'
        $this->updateOrderStatus($order_id, 'complaint');
        return $this->conn->prepare($query)->execute([':oid' => $order_id, ':uid' => $user_id, ':reason' => $reason]);
    }

    // [NEW] Cập nhật trạng thái VIP (0: Thường, 1: VIP)
    public function updateProductVip($id, $is_vip) {
        $sql = "UPDATE {$this->table_name} SET is_vip = :vip WHERE id = :id";
        return $this->conn->prepare($sql)->execute([':vip' => $is_vip, ':id' => $id]);
    }

    // --- [NEW] TÍNH NĂNG ĐÁNH GIÁ ---
    
    // 1. Thêm đánh giá mới
    public function addReview($product_id, $user_id, $rating, $comment) {
        $sql = "INSERT INTO reviews (product_id, user_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$product_id, $user_id, $rating, $comment]);
    }

    // 2. Lấy danh sách đánh giá của 1 sản phẩm (ĐÃ SỬA LỖI SQL)
   // Sửa dòng SQL trong hàm getReviewsByProductId
public function getReviewsByProductId($product_id) {
    // Lưu ý: Đổi chữ 'product_id' sau dấu chấm thành tên cột thật trong DB của bạn
    // Ví dụ nếu DB là id_product thì viết: WHERE r.id_product = :id
    
    $sql = "SELECT r.*, a.fullname, a.avatar 
            FROM reviews r 
            JOIN account a ON r.user_id = a.id 
            WHERE r.product_id = :id 
            ORDER BY r.created_at DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([':id' => $product_id]);
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
}
?>