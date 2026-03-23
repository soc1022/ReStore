<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    // ==========================================
    // 1. CÁC HÀM CƠ BẢN & ĐĂNG KÝ
    // ==========================================

    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // [NEW] Hàm này thêm vào để hỗ trợ trang Thanh Toán (Checkout) lấy địa chỉ
    public function getAccountById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAccountByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($username, $fullname, $password, $email = '', $phone = '') {
        $query = "INSERT INTO " . $this->table_name . " (username, password, fullname, email, phone, role, status) 
                  VALUES (:username, :password, :fullname, :email, :phone, 'user', 'active')";
        $stmt = $this->conn->prepare($query);
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":fullname", $fullname);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":phone", $phone);

        return $stmt->execute();
    }

    // ==========================================
    // 2. QUẢN LÝ THÔNG TIN (PROFILE)
    // ==========================================
    
    public function updateFullProfile($id, $fullname, $email, $phone, $province, $district, $ward, $detail, $bank_name, $bank_card, $bank_owner, $avatar = null) {
        try {
            $query = "UPDATE " . $this->table_name . " SET 
                      fullname = :fullname, 
                      email = :email, 
                      phone = :phone,
                      province = :province, 
                      district = :district, 
                      ward = :ward, 
                      detail_address = :detail,
                      bank_name = :b_name, 
                      bank_card_number = :b_card, 
                      bank_owner = :b_owner";
            
            $params = [
                ':fullname' => $fullname,
                ':email' => $email,
                ':phone' => $phone,
                ':province' => $province,
                ':district' => $district,
                ':ward' => $ward,
                ':detail' => $detail,
                ':b_name' => $bank_name,
                ':b_card' => $bank_card,
                ':b_owner' => $bank_owner,
                ':id' => $id
            ];

            if ($avatar) {
                $query .= ", avatar = :avatar";
                $params[':avatar'] = $avatar;
            }

            $query .= " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            return $stmt->execute($params);

        } catch (PDOException $e) {
            // Ghi log lỗi thay vì in ra màn hình để tránh lộ thông tin
            error_log("Update Profile Error: " . $e->getMessage());
            return false;
        }
    }

    // Hàm update nhanh (giữ lại để tương thích ngược)
    public function updateProfile($id, $fullname, $email, $phone, $avatar = null) {
        $query = "UPDATE " . $this->table_name . " SET fullname = :fullname, email = :email, phone = :phone";
        $params = [':fullname' => $fullname, ':email' => $email, ':phone' => $phone, ':id' => $id];

        if ($avatar) {
            $query .= ", avatar = :avatar";
            $params[':avatar'] = $avatar;
        }
        $query .= " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    public function changePassword($id, $new_password) {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        return $stmt->execute([':password' => $hashed_password, ':id' => $id]);
    }

    // ==========================================
    // 3. DÀNH CHO ADMIN
    // ==========================================

    // [QUAN TRỌNG] Hàm này cần thiết cho tính năng Khóa/Mở khóa User
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function getRecentUsers($limit = 5) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role != 'admin' ORDER BY id DESC LIMIT " . (int)$limit;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAllUsers() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role != 'admin' ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function deleteUser($id) {
        try {
            $this->conn->beginTransaction();
            // Xóa dữ liệu liên quan trước khi xóa tài khoản
            $this->conn->prepare("DELETE FROM product WHERE user_id = :uid")->execute([':uid' => $id]);
            $this->conn->prepare("DELETE FROM orders WHERE user_id = :uid")->execute([':uid' => $id]);
            
            // Xóa địa chỉ giao hàng (nếu có bảng này)
            try {
                $this->conn->prepare("DELETE FROM user_addresses WHERE user_id = :uid")->execute([':uid' => $id]);
            } catch (Exception $e) {
                // Bỏ qua lỗi nếu bảng không tồn tại
            }
            
            // Cuối cùng xóa tài khoản
            $this->conn->prepare("DELETE FROM " . $this->table_name . " WHERE id = :uid")->execute([':uid' => $id]);
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>