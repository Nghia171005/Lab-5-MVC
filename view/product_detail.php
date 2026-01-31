<h2>👁 Chi tiết sản phẩm</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title"><?= htmlspecialchars($product['name']) ?></h4>
        <p class="card-text">
            <strong>Giá:</strong> <?= number_format($product['price']) ?> đ
        </p>

        <a href="index.php?page=product_edit&id=<?= $product['id'] ?>"
           class="btn btn-warning">✏ Sửa</a>
        <a href="index.php?page=product_list"
           class="btn btn-secondary">⬅ Quay lại</a>
    </div>
</div>
