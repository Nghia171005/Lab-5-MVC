<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController {

    public function index() {
        $products = (new Product())->all();
        require __DIR__ . "/../../view/product_list.php";
    }

    public function add() {
        require __DIR__ . "/../../view/product_add.php";
    }

    public function detail() {
        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm");
        }

        $product = (new Product())->find($_GET['id']);
        require __DIR__ . "/../../view/product_detail.php";
    }

   public function store() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die("Phương thức không hợp lệ");
    }

    if (empty($_POST['name']) || empty($_POST['price'])) {
        die("Không được để trống");
    }

    (new Product())->insert($_POST);

    // ✅ Sau khi lưu → quay về danh sách sản phẩm
    header("Location: index.php?page=products");
    exit;
}


    public function delete() {
        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm");
        }

        (new Product())->delete($_GET['id']);
        header("Location: index.php?page=products");
        exit;
    }
}
