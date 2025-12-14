<?php
$pageTitle = 'Edit Produk';
require_once 'views/layouts/header.php';
?>

<div class="page-header">
    <h1>Edit Produk</h1>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="form-container">
    <form method="POST" action="index.php?action=edit&id=<?= $product['id'] ?>" class="product-form">
        <div class="form-row">
            <div class="form-group">
                <label for="sku">SKU <span class="required">*</span></label>
                <input type="text" id="sku" name="sku" required 
                       value="<?= htmlspecialchars($_POST['sku'] ?? $product['sku']) ?>">
                <?php if (isset($errors['sku'])): ?>
                    <span class="error-text"><?= htmlspecialchars($errors['sku'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="name">Nama Produk <span class="required">*</span></label>
                <input type="text" id="name" name="name" required 
                       value="<?= htmlspecialchars($_POST['name'] ?? $product['name']) ?>">
                <?php if (isset($errors['name'])): ?>
                    <span class="error-text"><?= htmlspecialchars($errors['name'][0]) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3"><?= htmlspecialchars($_POST['description'] ?? $product['description']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Kategori <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" 
                                <?= ($_POST['category_id'] ?? $product['category_id']) == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?>
                    <span class="error-text"><?= htmlspecialchars($errors['category_id'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" required>
                    <option value="tersedia" <?= ($_POST['status'] ?? $product['status']) == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="habis" <?= ($_POST['status'] ?? $product['status']) == 'habis' ? 'selected' : '' ?>>Habis</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Stok <span class="required">*</span></label>
                <input type="number" id="stock" name="stock" min="0" required 
                       value="<?= htmlspecialchars($_POST['stock'] ?? $product['stock']) ?>">
                <?php if (isset($errors['stock'])): ?>
                    <span class="error-text"><?= htmlspecialchars($errors['stock'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="price">Harga <span class="required">*</span></label>
                <input type="number" id="price" name="price" min="0" step="0.01" required 
                       value="<?= htmlspecialchars($_POST['price'] ?? $product['price']) ?>">
                <?php if (isset($errors['price'])): ?>
                    <span class="error-text"><?= htmlspecialchars($errors['price'][0]) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'views/layouts/footer.php'; ?>
