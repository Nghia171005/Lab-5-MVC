<?php
require __DIR__ . '/vendor/autoload.php';

use App\Models\Product;

$page = $_GET['page'] ?? 'home';
$productModel = new Product();

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
if ($page === 'home') {
    $title = 'Trang chủ';
    require 'App/Views/layout/header.php';
    ?>
        <div class="text-center">
            <h1 class="mb-3">👋 Mini MVC Product</h1>
            <p class="text-muted">Quản lý sản phẩm bằng PHP + MVC</p>
            <a href="index.php?page=product_list" class="btn btn-primary">
                📦 Quản lý sản phẩm
            </a>
        </div>
    <?php
    require 'App/Views/layout/footer.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PRODUCT LIST
|--------------------------------------------------------------------------
*/
if ($page === 'product_list') {
    $title = 'Danh sách sản phẩm';
    $products = $productModel->all();

    require 'view/header.php';
    require 'view/product_list.php';
    require 'view/footer.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PRODUCT ADD
|--------------------------------------------------------------------------
*/
if ($page === 'product_add') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productModel->insert($_POST);
        header('Location: index.php?page=product_list');
        exit;
    }

    $title = 'Thêm sản phẩm';
    require 'view/header.php';
    require 'view/product_add.php';
    require 'view/footer.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PRODUCT EDIT
|--------------------------------------------------------------------------
*/
if ($page === 'product_edit') {

    $id = $_GET['id'] ?? null;
    if (!$id) die('Thiếu ID');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productModel->update($id, $_POST);
        header('Location: index.php?page=product_list');
        exit;
    }

    $product = $productModel->find($id);
    $title = 'Sửa sản phẩm';

    require 'view/header.php';
    require 'view/product_edit.php';
    require 'view/footer.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PRODUCT DETAIL
|--------------------------------------------------------------------------
*/
if ($page === 'product_detail') {

    $id = $_GET['id'] ?? null;
    if (!$id) die('Thiếu ID');

    $product = $productModel->find($id);
    $title = 'Chi tiết sản phẩm';

    require 'view/header.php';
    require 'view/product_detail.php';
    require 'view/footer.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| PRODUCT DELETE
|--------------------------------------------------------------------------
*/
if ($page === 'product_delete') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $productModel->delete($id);
    }
    header('Location: index.php?page=product_list');
    exit;
}

/*
|--------------------------------------------------------------------------
| 404
|--------------------------------------------------------------------------
*/
require 'view/header.php';
echo "<h3>404 - Page Not Found</h3>";
require 'view/footer.php';