<h2 class="mb-3">📦 Danh sách sản phẩm</h2>

<a href="index.php?page=product_add" class="btn btn-success mb-3">
    ➕ Thêm sản phẩm
</a>

<table class="table table-hover table-bordered align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td class="text-center"><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= number_format($p['price']) ?> đ</td>
            <td class="text-center">
                <a class="btn btn-info btn-sm"
                   href="index.php?page=product_detail&id=<?= $p['id'] ?>">👁</a>
                <a class="btn btn-warning btn-sm"
                   href="index.php?page=product_edit&id=<?= $p['id'] ?>">✏</a>
                <a class="btn btn-danger btn-sm"
                   href="index.php?page=product_delete&id=<?= $p['id'] ?>"
                   onclick="return confirm('Xóa sản phẩm?')">🗑</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
