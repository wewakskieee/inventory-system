<?php

class AuthService {
    private $userModel;
    private $validator;

    public function __construct(User $userModel, Validator $validator) {
        $this->userModel = $userModel;
        $this->validator = $validator;
    }

    public function login($username, $password) {
        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            throw new ValidationException(['login' => 'Username atau password salah']);
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            throw new ValidationException(['login' => 'Username atau password salah']);
        }

        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['fullname']);
        Session::set('user_role', $user['role']);

        return $user;
    }

    public function logout() {
        Session::destroy();
    }

    public function checkAuth() {
        if (!Session::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function checkAdmin() {
        $this->checkAuth();
        if (!Session::isAdmin()) {
            Session::setFlash('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
            header('Location: index.php');
            exit;
        }
    }
}
