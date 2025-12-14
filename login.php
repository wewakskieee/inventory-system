<?php
require_once 'config/Database.php';
require_once 'exceptions/DatabaseException.php';
require_once 'exceptions/ValidationException.php';
require_once 'interfaces/CRUDInterface.php';
require_once 'interfaces/ValidationInterface.php';
require_once 'abstracts/BaseModel.php';
require_once 'models/User.php';
require_once 'utils/Validator.php';
require_once 'utils/Session.php';
require_once 'services/AuthService.php';
require_once 'controllers/AuthController.php';

Session::start();

$userModel = new User();
$validator = new Validator();
$authService = new AuthService($userModel, $validator);
$authController = new AuthController($authService);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login();
} else {
    $authController->showLogin();
}
