<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
    <title>Home MVC</title>
</head>
<body>
    <h1><?= $message ?></h1>
    <p><?= $studentInfo ?></p>
</body>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <style>
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2>Danh sách sản phẩm</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
    </tr>

    <!-- <?php foreach ($products as $p): ?> -->
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['name'] ?></td>
        <td><?= number_format($p['price']) ?> đ</td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
