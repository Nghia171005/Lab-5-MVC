<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Home MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h1>
        <?= htmlspecialchars($message ?? 'Chào mừng đến với Mini MVC') ?>
    </h1>

    <?php if (!empty($studentInfo)): ?>
        <p><?= htmlspecialchars($studentInfo) ?></p>
    <?php endif; ?>

    <hr>

    <div class="d-flex gap-2">
        <a href="index.php?page=product_list" class="btn btn-primary">
            📦 Danh sách sản phẩm
        </a>

        <a href="index.php?page=product_add" class="btn btn-success">
            ➕ Thêm sản phẩm
        </a>
    </div>

</body>
</html>
