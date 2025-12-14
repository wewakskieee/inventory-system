<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/Database.php';
require_once 'abstracts/BaseModel.php';
require_once 'interfaces/CRUDInterface.php';
require_once 'models/Product.php';
require_once 'models/Category.php';
require_once 'utils/Session.php';

Session::start();

if (!Session::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$productModel = new Product();
$categoryModel = new Category();

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (Session::isAdmin()) {
        $productModel->delete($_GET['id']);
        Session::setFlash('success', 'Produk berhasil dihapus');
        header('Location: products.php');
        exit;
    }
}

// CEK STOK RENDAH
$lowStockThreshold = 10; // Batas stok rendah (bisa diubah sesuai kebutuhan)
$lowStockProducts = $productModel->getLowStock($lowStockThreshold);
$lowStockCount = count($lowStockProducts);

// Get filter
$categoryFilter = $_GET['category'] ?? '';
$searchKeyword = $_GET['search'] ?? '';
$showLowStock = $_GET['low_stock'] ?? '';

// Get products
if ($showLowStock) {
    $products = $lowStockProducts;
} elseif ($searchKeyword) {
    $products = $productModel->search($searchKeyword);
} elseif ($categoryFilter) {
    $products = $productModel->filterByCategory($categoryFilter);
} else {
    $products = $productModel->getAll();
}

$categories = $categoryModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Sistem Inventaris</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'views/layouts/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Daftar Produk</h1>
                <p class="page-subtitle">Kelola data inventaris barang</p>
            </div>
            <?php if (Session::isAdmin()): ?>
                <a href="product-create.php" class="btn btn-primary">Tambah Produk</a>
            <?php endif; ?>
        </div>

        <!-- ALERT STOK RENDAH -->
        <?php if ($lowStockCount > 0 && !$showLowStock): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Peringatan Stok Rendah!</strong>
                <p>Ada <?php echo $lowStockCount; ?> produk dengan stok di bawah <?php echo $lowStockThreshold; ?> unit.</p>
                <a href="products.php?low_stock=1" class="btn btn-sm btn-warning" style="margin-top: 0.5rem;">
                    Lihat Produk Stok Rendah
                </a>
            </div>
        <?php endif; ?>

        <?php if ($showLowStock): ?>
            <div class="alert alert-info">
                <strong>📦 Menampilkan Produk dengan Stok Rendah (≤ <?php echo $lowStockThreshold; ?> unit)</strong>
                <a href="products.php" class="btn btn-sm btn-secondary" style="margin-left: 1rem;">
                    Tampilkan Semua Produk
                </a>
            </div>
        <?php endif; ?>

        <?php if (Session::getFlash('success')): ?>
            <div class="alert alert-success"><?php echo Session::getFlash('success'); ?></div>
        <?php endif; ?>

        <div class="filter-section">
            <form method="GET" class="filter-form">
                <input type="text" name="search" placeholder="Cari nama, SKU, atau deskripsi..." 
                       value="<?php echo htmlspecialchars($searchKeyword); ?>">

                <select name="category">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo $categoryFilter == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-secondary">Filter</button>
                <a href="products.php" class="btn btn-secondary">Reset</a>
            </form>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data produk</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr <?php echo $product['stock'] <= $lowStockThreshold ? 'class="row-warning"' : ''; ?>>
                                <td><?php echo htmlspecialchars($product['sku']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <?php if ($product['description']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 50)); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                <td>
                                    <?php if ($product['stock'] <= 5): ?>
                                        <span class="badge badge-danger">
                                            ⚠️ <?php echo $product['stock']; ?> (Sangat Rendah)
                                        </span>
                                    <?php elseif ($product['stock'] <= $lowStockThreshold): ?>
                                        <span class="badge badge-warning">
                                            ⚠️ <?php echo $product['stock']; ?> (Rendah)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $product['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo $product['status'] === 'active' ? 'Aktif' : 'Nonaktif'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (Session::isAdmin()): ?>
                                        <a href="product-edit.php?id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-secondary">Edit</a>
                                        <a href="products.php?action=delete&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>
