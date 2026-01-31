<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Mini MVC' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏠 Mini MVC</a>
        <div>
            <a href="index.php?page=product_list" class="btn btn-light btn-sm">
                📦 Sản phẩm
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
