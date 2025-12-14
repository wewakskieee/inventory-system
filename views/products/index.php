<?php
// Ambil data dari controller
$lowStockThreshold = 10;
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
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Daftar Produk</h1>
                <p class="page-subtitle">Kelola data inventaris barang</p>
            </div>
            <?php if (Session::isAdmin()): ?>
                <a href="?controller=product&action=create" class="btn btn-primary">Tambah Produk</a>
            <?php endif; ?>
        </div>

        <!-- ALERT STOK RENDAH -->
        <?php if (isset($lowStockCount) && $lowStockCount > 0 && !isset($_GET['low_stock'])): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Peringatan Stok Rendah!</strong>
                <p>Ada <?php echo $lowStockCount; ?> produk dengan stok di bawah <?php echo $lowStockThreshold; ?> unit.</p>
                <a href="?controller=product&action=index&low_stock=1" class="btn btn-sm btn-warning" style="margin-top: 0.5rem;">
                    Lihat Produk Stok Rendah
                </a>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['low_stock'])): ?>
            <div class="alert alert-info">
                <strong>📦 Menampilkan Produk dengan Stok Rendah (≤ <?php echo $lowStockThreshold; ?> unit)</strong>
                <a href="?controller=product&action=index" class="btn btn-sm btn-secondary" style="margin-left: 1rem;">
                    Tampilkan Semua Produk
                </a>
            </div>
        <?php endif; ?>

        <?php if (Session::getFlash('success')): ?>
            <div class="alert alert-success"><?php echo Session::getFlash('success'); ?></div>
        <?php endif; ?>

        <!-- SEARCH & FILTER -->
        <div class="filter-section">
            <form method="GET" class="filter-form-improved">
                <input type="hidden" name="controller" value="product">
                <input type="hidden" name="action" value="index">

                <div class="search-box">
                    <input type="text" 
                           name="search" 
                           placeholder="Cari berdasarkan nama, SKU, atau deskripsi..." 
                           value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                           class="search-input">
                </div>

                <div class="filter-controls">
                    <select name="category" class="filter-select">
                        <option value="">Semua Kategori</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                        <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="?controller=product&action=index" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>NAMA PRODUK</th>
                        <th>KATEGORI</th>
                        <th>STOK</th>
                        <th>HARGA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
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
                                    <?php if (!empty($product['description'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 50)); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($product['stock'] == 0): ?>
                                        <span class="badge badge-danger">
                                            0 (Habis)
                                        </span>
                                    <?php elseif ($product['stock'] <= 5): ?>
                                        <span class="badge badge-danger">
                                            ⚠️ <?php echo $product['stock']; ?>
                                        </span>
                                        <small style="display:block; color: #fca5a5; font-size: 0.8rem; margin-top: 0.2rem;">Sangat Rendah</small>
                                    <?php elseif ($product['stock'] <= $lowStockThreshold): ?>
                                        <span class="badge badge-warning">
                                            ⚠️ <?php echo $product['stock']; ?>
                                        </span>
                                        <small style="display:block; color: #fbbf24; font-size: 0.8rem; margin-top: 0.2rem;">Rendah</small>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php 
                                    // LOGIC STATUS - PRIORITAS: Stok dulu, baru status field
                                    if ($product['stock'] == 0): 
                                        // Jika stok 0 = Habis (walaupun status active)
                                    ?>
                                        <span class="badge badge-danger">Habis</span>
                                    <?php elseif ($product['stock'] > 0): 
                                        // Jika ada stok = Tersedia (abaikan field status)
                                    ?>
                                        <span class="badge badge-success">Tersedia</span>
                                    <?php else: 
                                        // Fallback jika ada kondisi lain
                                    ?>
                                        <span class="badge badge-secondary">Tidak Tersedia</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (Session::isAdmin()): ?>
                                        <a href="?controller=product&action=edit&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-secondary">Edit</a>
                                        <a href="?controller=product&action=delete&id=<?php echo $product['id']; ?>" 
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

    <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
