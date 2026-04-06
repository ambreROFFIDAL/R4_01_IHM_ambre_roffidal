<?php
require_once __DIR__ . '/../Services/PlatsUtilisateursService.php';

class PlatsController {
    public function index() {
        $service = new PlatsUtilisateursService();
        $plats = $service->getPlats();
        require_once __DIR__ . '/../Views/plats/index.php';
    }
}