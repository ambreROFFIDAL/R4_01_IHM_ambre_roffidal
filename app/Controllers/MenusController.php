<?php
require_once '../app/Services/MenuService.php';

class MenusController {
    private $menuService;

    public function __construct() {
        $this->menuService = new MenuService();
    }

    public function index() {
        $menus = $this->menuService->getMenus();
        // C'est ici qu'on assemble la vue
        require_once '../app/Views/layouts/header.php';
        require_once '../app/Views/menus/index.php';
        require_once '../app/Views/layouts/footer.php';
    }
}