<?php

class Stock extends BaseModel {

    protected function getTableName(): string {
        return 'stock_history';
    }

    public function addHistory($productId, $userId, $type, $quantity, $note = null) {
        $query = "INSERT INTO stock_history (product_id, user_id, type, quantity, note) 
                  VALUES (:product_id, :user_id, :type, :quantity, :note)";
        $params = [
            ':product_id' => $productId,
            ':user_id' => $userId,
            ':type' => $type,
            ':quantity' => $quantity,
            ':note' => $note
        ];
        return $this->execute($query, $params);
    }

    public function getHistoryByProduct($productId) {
        $query = "SELECT sh.*, u.fullname as user_name 
                  FROM stock_history sh 
                  LEFT JOIN users u ON sh.user_id = u.id 
                  WHERE sh.product_id = :product_id 
                  ORDER BY sh.created_at DESC";
        return $this->fetchAll($query, [':product_id' => $productId]);
    }
}
