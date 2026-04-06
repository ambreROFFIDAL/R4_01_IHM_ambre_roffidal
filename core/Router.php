<?php
class Router {
    public function dispatch($url) {
        $url = trim($url, '/');
        $parts = explode('/', $url);
        $controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'PlatsController';
        $action = $parts[1] ?? 'index';

        if (file_exists("../app/Controllers/$controllerName.php")) {
            require_once "../app/Controllers/$controllerName.php";
            $controller = new $controllerName();
            if (method_exists($controller, $action)) {
                $controller->$action($parts[2] ?? null);
            }
        } else {
            die("Erreur 404 : Contrôleur $controllerName introuvable.");
        }
    }
}