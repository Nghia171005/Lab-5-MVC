<h2>✏ Sửa sản phẩm</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" name="price" class="form-control"
               value="<?= $product['price'] ?>" required>
    </div>

    <button class="btn btn-primary">💾 Cập nhật</button>
    <a href="index.php?page=product_list" class="btn btn-secondary">⬅ Quay lại</a>
</form>
