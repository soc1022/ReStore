<?php
class CategoryModel {
    private $conn;
    private $table_name = "category";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * 
     * 
     * 
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getCategories() {
        return $this->getAll(); // Trỏ về getAll để đồng bộ
    }

    // Lấy thông tin một danh mục theo ID
    public function getCategoryById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * TÍNH NĂNG THỐNG KÊ (DÀNH CHO HEADER/FOOTER):
     * Lấy danh sách danh mục kèm theo số lượng sản phẩm đang có trong đó
     * Giúp khôi phục tính năng "Ấn vào danh mục hiện số lượng"
     */
    public function getCategoriesWithCount() {
        $query = "SELECT c.*, COUNT(p.id) as product_count 
                  FROM " . $this->table_name . " c 
                  LEFT JOIN product p ON c.id = p.category_id 
                  GROUP BY c.id ORDER BY c.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Thêm danh mục mới
    public function addCategory($name, $description = "") {
        $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    // Cập nhật danh mục
    public function updateCategory($id, $name, $description) {
        $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    /**
     * XÓA DANH MỤC (Có kiểm tra ràng buộc dữ liệu)
     * Đảm bảo tính toàn vẹn dữ liệu cho sàn Restore Luxury
     */
    public function deleteCategory($id) {
        // 1. Kiểm tra xem có sản phẩm nào đang dùng danh mục này không
        $checkQuery = "SELECT id FROM product WHERE category_id = :id LIMIT 1";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([':id' => $id]);
        
        if ($checkStmt->fetch()) {
            // Trả về false nếu danh mục đang được sử dụng, không cho phép xóa
            return false; 
        }

        // 2. Nếu an toàn thì tiến hành xóa
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}