<?php

class AuthController {
    private $authService;

    public function __construct(AuthService $authService) {
        $this->authService = $authService;
    }

    public function showLogin() {
        if (Session::isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
        require_once 'views/login.php';
    }

    public function login() {
        try {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $this->authService->login($username, $password);

            Session::setFlash('success', 'Login berhasil!');
            header('Location: index.php');
            exit;
        } catch (ValidationException $e) {
            Session::setFlash('error', $e->getErrors()['login'] ?? 'Login gagal');
            header('Location: login.php');
            exit;
        }
    }

    public function logout() {
        $this->authService->logout();
        header('Location: login.php');
        exit;
    }
}
