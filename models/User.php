<?php

class User extends BaseModel implements CRUDInterface {

    protected function getTableName(): string {
        return 'users';
    }

    public function create(array $data) {
        $query = "INSERT INTO users (username, password, fullname, role) VALUES (:username, :password, :fullname, :role)";
        $params = [
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':fullname' => $data['fullname'],
            ':role' => $data['role'] ?? 'staff'
        ];
        $this->execute($query, $params);
        return $this->db->lastInsertId();
    }

    public function read($id) {
        $query = "SELECT id, username, fullname, role, created_at FROM users WHERE id = :id";
        return $this->fetch($query, [':id' => $id]);
    }

    public function update($id, array $data) {
        $query = "UPDATE users SET fullname = :fullname, role = :role WHERE id = :id";
        $params = [
            ':id' => $id,
            ':fullname' => $data['fullname'],
            ':role' => $data['role']
        ];
        return $this->execute($query, $params);
    }

    public function delete($id) {
        $query = "DELETE FROM users WHERE id = :id";
        return $this->execute($query, [':id' => $id]);
    }

    public function getAll() {
        $query = "SELECT id, username, fullname, role, created_at FROM users ORDER BY created_at DESC";
        return $this->fetchAll($query);
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM users WHERE username = :username";
        return $this->fetch($query, [':username' => $username]);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
