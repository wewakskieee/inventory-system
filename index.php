<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/Database.php';
require_once 'exceptions/DatabaseException.php';
require_once 'exceptions/ValidationException.php';
require_once 'interfaces/CRUDInterface.php';
require_once 'interfaces/ValidationInterface.php';
require_once 'abstracts/BaseModel.php';
require_once 'models/User.php';
require_once 'models/Category.php';
require_once 'models/Product.php';
require_once 'models/Stock.php';
require_once 'utils/Validator.php';
require_once 'utils/Session.php';
require_once 'services/AuthService.php';
require_once 'services/ProductService.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/ProductController.php';

Session::start();

// Dependency Injection
$userModel = new User();
$categoryModel = new Category();
$productModel = new Product();
$stockModel = new Stock();
$validator = new Validator();

$authService = new AuthService($userModel, $validator);
$productService = new ProductService($productModel, $categoryModel, $stockModel, $validator);

$authController = new AuthController($authService);
$productController = new ProductController($productService, $categoryModel);

// Check authentication
$authService->checkAuth();

// Routing
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $productController->create();
        break;
    case 'edit':
        $id = $_GET['id'] ?? null;
        $productController->edit($id);
        break;
    case 'delete':
        $id = $_GET['id'] ?? null;
        $productController->delete($id);
        break;
    default:
        $productController->index();
        break;
}
