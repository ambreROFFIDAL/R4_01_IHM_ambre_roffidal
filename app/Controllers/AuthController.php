<?php
class AuthController {
    public function index() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) session_start();

            $_SESSION['user_prenom'] = $_POST['prenom'];
            $_SESSION['user_nom'] = $_POST['nom'];

            // Redirection explicite vers index.php
            header('Location: /index.php?url=plats/index');
            exit();
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: /index.php?url=auth/index');
        exit();
    }
}