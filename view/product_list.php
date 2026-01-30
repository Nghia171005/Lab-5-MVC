<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm</title>
</head>
<body>
    <h2>Danh sách sản phẩm</h2>
    <ul>
        <?php foreach ($products as $p): ?>
            <li>
                <strong><?= $p['name'] ?></strong> -
                <?= number_format($p['price']) ?> VNĐ
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
