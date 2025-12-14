<?php
class ProductController {
    private $productService;
    private $categoryModel;

    public function __construct($productService, $categoryModel) {
        $this->productService = $productService;
        $this->categoryModel = $categoryModel;
    }

    public function index() {
        // Cek stok rendah
        $productModel = $this->productService->getProductModel();
        $lowStockThreshold = 10;
        $lowStockProducts = $productModel->getLowStock($lowStockThreshold);
        $lowStockCount = count($lowStockProducts);

        // Get categories
        $categories = $this->categoryModel->getAll();

        // Handle filter
        $showLowStock = $_GET['low_stock'] ?? '';
        $searchKeyword = $_GET['search'] ?? '';
        $categoryFilter = $_GET['category'] ?? '';

        // Get products
        if ($showLowStock) {
            $products = $lowStockProducts;
        } elseif ($searchKeyword) {
            $products = $this->productService->searchProducts($searchKeyword);
        } elseif ($categoryFilter) {
            $products = $this->productService->filterByCategory($categoryFilter);
        } else {
            $products = $this->productService->getAllProducts();
        }

        // Pass ke view
        require_once 'views/products/index.php';
    }

    public function create() {
        if (!Session::isAdmin()) {
            header('Location: index.php');
            exit;
        }

        $categories = $this->categoryModel->getAll();
        $errors = [];
        $oldData = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'sku' => $_POST['sku'] ?? '',
                    'name' => $_POST['name'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'category_id' => $_POST['category_id'] ?? '',
                    'price' => $_POST['price'] ?? '',
                    'stock' => $_POST['stock'] ?? '',
                    'status' => $_POST['status'] ?? 'active',
                    'created_by' => Session::getUserId()
                ];

                $this->productService->createProduct($data);
                Session::setFlash('success', 'Produk berhasil ditambahkan');
                header('Location: index.php?controller=product&action=index');
                exit;
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
                $oldData = $_POST;
            }
        }

        require_once 'views/products/create.php';
    }

    public function edit($id) {
        if (!Session::isAdmin()) {
            header('Location: index.php');
            exit;
        }

        $product = $this->productService->getProduct($id);
        if (!$product) {
            Session::setFlash('error', 'Produk tidak ditemukan');
            header('Location: index.php?controller=product&action=index');
            exit;
        }

        $categories = $this->categoryModel->getAll();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'sku' => $_POST['sku'] ?? '',
                    'name' => $_POST['name'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'category_id' => $_POST['category_id'] ?? '',
                    'price' => $_POST['price'] ?? '',
                    'stock' => $_POST['stock'] ?? '',
                    'status' => $_POST['status'] ?? 'active'
                ];

                $this->productService->updateProduct($id, $data);
                Session::setFlash('success', 'Produk berhasil diupdate');
                header('Location: index.php?controller=product&action=index');
                exit;
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
                $product = array_merge($product, $_POST);
            }
        }

        require_once 'views/products/edit.php';
    }

    public function delete($id) {
        if (!Session::isAdmin()) {
            header('Location: index.php');
            exit;
        }

        try {
            $this->productService->deleteProduct($id);
            Session::setFlash('success', 'Produk berhasil dihapus');
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
        }

        header('Location: index.php?controller=product&action=index');
        exit;
    }
}
