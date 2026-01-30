<?php
namespace App\Models;

class Product extends BaseModel {
    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }
}
