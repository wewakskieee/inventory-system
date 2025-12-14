<?php

class Category extends BaseModel implements CRUDInterface {

    protected function getTableName(): string {
        return 'categories';
    }

    public function create(array $data) {
        $query = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $params = [
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null
        ];
        $this->execute($query, $params);
        return $this->db->lastInsertId();
    }

    public function read($id) {
        $query = "SELECT * FROM categories WHERE id = :id";
        return $this->fetch($query, [':id' => $id]);
    }

    public function update($id, array $data) {
        $query = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null
        ];
        return $this->execute($query, $params);
    }

    public function delete($id) {
        $query = "DELETE FROM categories WHERE id = :id";
        return $this->execute($query, [':id' => $id]);
    }

    public function getAll() {
        $query = "SELECT * FROM categories ORDER BY name ASC";
        return $this->fetchAll($query);
    }
}
