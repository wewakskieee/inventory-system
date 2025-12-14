<?php
require_once 'interfaces/CRUDInterface.php';

class Product extends BaseModel implements CRUDInterface {

    protected function getTableName() {
        return 'products';
    }

    public function create($data) {
        $query = "INSERT INTO products 
                  (sku, name, description, category_id, price, stock, status, created_by) 
                  VALUES (:sku, :name, :description, :category_id, :price, :stock, :status, :created_by)";

        $this->execute($query, [
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':category_id' => $data['category_id'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':status' => $data['status'] ?? 'active',
            ':created_by' => $data['created_by']
        ]);

        return $this->db->lastInsertId();
    }

    public function read($id) {
        $query = "SELECT p.*, c.name as category_name, u.username as creator_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN users u ON p.created_by = u.id
                  WHERE p.id = :id";
        return $this->fetch($query, [':id' => $id]);
    }

    public function update($id, $data) {
        $query = "UPDATE products SET 
                  sku = :sku,
                  name = :name,
                  description = :description,
                  category_id = :category_id,
                  price = :price,
                  stock = :stock,
                  status = :status
                  WHERE id = :id";

        $this->execute($query, [
            ':id' => $id,
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':category_id' => $data['category_id'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':status' => $data['status']
        ]);

        return true;
    }

    public function delete($id) {
        $query = "DELETE FROM products WHERE id = :id";
        $this->execute($query, [':id' => $id]);
        return true;
    }

    public function getAll() {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  ORDER BY p.created_at DESC";
        return $this->fetchAll($query);
    }

    public function search($keyword) {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.name LIKE :keyword1 
                  OR p.sku LIKE :keyword2 
                  OR p.description LIKE :keyword3
                  ORDER BY p.created_at DESC";

        $searchTerm = "%{$keyword}%";

        return $this->fetchAll($query, [
            ':keyword1' => $searchTerm,
            ':keyword2' => $searchTerm,
            ':keyword3' => $searchTerm
        ]);
    }

    public function filterByCategory($categoryId) {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.category_id = :category_id
                  ORDER BY p.created_at DESC";

        return $this->fetchAll($query, [':category_id' => $categoryId]);
    }

    public function checkSkuExists($sku, $excludeId = null) {
        if ($excludeId) {
            $query = "SELECT COUNT(*) as count FROM products 
                      WHERE sku = :sku AND id != :id";
            $result = $this->fetch($query, [':sku' => $sku, ':id' => $excludeId]);
        } else {
            $query = "SELECT COUNT(*) as count FROM products WHERE sku = :sku";
            $result = $this->fetch($query, [':sku' => $sku]);
        }

        return $result['count'] ?? 0;
    }

    // METHOD BARU: Untuk fitur stok rendah
    public function getLowStock($threshold = 10) {
        $query = "SELECT p.*, c.name as category_name
                  FROM products p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.stock <= :threshold AND p.status = 'active'
                  ORDER BY p.stock ASC";

        return $this->fetchAll($query, [':threshold' => $threshold]);
    }

    public function countLowStock($threshold = 10) {
        $query = "SELECT COUNT(*) as count FROM products 
                  WHERE stock <= :threshold AND status = 'active'";

        $result = $this->fetch($query, [':threshold' => $threshold]);
        return $result['count'] ?? 0;
    }
}
