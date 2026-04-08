<?php
class AuthController {

    public function index() {
        require_once '../app/Views/layouts/header.php';
        require_once __DIR__ . '/../Views/auth/login.php';
        require_once '../app/Views/layouts/footer.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // On stocke les infos du formulaire en session
            $_SESSION['user_prenom'] = $_POST['prenom'];
            $_SESSION['user_nom'] = $_POST['nom'];

            // Redirection vers l'accueil ou les plats
            header('Location: /index.php?url=plats/index');
            exit();
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /index.php?url=auth/index');
        exit();
    }
}