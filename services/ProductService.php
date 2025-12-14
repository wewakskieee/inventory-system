<?php
class ProductService {
    private $productModel;
    private $categoryModel;
    private $stockModel;
    private $validator;

    public function __construct($productModel, $categoryModel, $stockModel, $validator) {
        $this->productModel = $productModel;
        $this->categoryModel = $categoryModel;
        $this->stockModel = $stockModel;
        $this->validator = $validator;
    }

    // TAMBAHAN: Method untuk mengakses product model
    public function getProductModel() {
        return $this->productModel;
    }

    public function createProduct($data) {
        $this->validateProduct($data);
        return $this->productModel->create($data);
    }

    public function updateProduct($id, $data) {
        $this->validateProduct($data, $id);
        return $this->productModel->update($id, $data);
    }

    public function deleteProduct($id) {
        return $this->productModel->delete($id);
    }

    public function getProduct($id) {
        return $this->productModel->read($id);
    }

    public function getAllProducts() {
        return $this->productModel->getAll();
    }

    public function searchProducts($keyword) {
        return $this->productModel->search($keyword);
    }

    public function filterByCategory($categoryId) {
        return $this->productModel->filterByCategory($categoryId);
    }

    private function validateProduct($data, $excludeId = null) {
        $this->validator->setRules([
            'sku' => 'required',
            'name' => 'required|min:3',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);

        if (!$this->validator->validate($data)) {
            throw new ValidationException($this->validator->getErrors());
        }

        if ($this->productModel->checkSkuExists($data['sku'], $excludeId)) {
            throw new ValidationException(['sku' => 'SKU sudah digunakan']);
        }
    }
}
