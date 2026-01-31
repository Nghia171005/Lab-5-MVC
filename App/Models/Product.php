<?php
namespace App\Models;

class Product extends BaseModel {

    public function all() {
        return $this->pdo
            ->query("SELECT * FROM products")
            ->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM products WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products (name, price)
             VALUES (:name, :price)"
        );

        return $stmt->execute([
            ':name'  => $data['name']  ?? '',
            ':price' => $data['price'] ?? 0
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE products 
             SET name = :name, price = :price
             WHERE id = :id"
        );

        return $stmt->execute([
            ':name'  => $data['name']  ?? '',
            ':price' => $data['price'] ?? 0,
            ':id'    => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM products WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }
}
