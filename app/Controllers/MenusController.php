<?php
class MenusController {

    public function index() {
        $service = new MenuService();
        $menus = $service->getMenus();

        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/menus/index.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    public function create() {
        // On vérifie que le service des plats existe avant de l'appeler
        if (class_exists('PlatsUtilisateursService')) {
            $platService = new PlatsUtilisateursService();
            $plats = $platService->getPlats();
        } else {
            $plats = []; // Évite le plantage si le service n'est pas chargé
        }

        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/menus/create.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $menuService = new MenuService();
            $platService = new PlatsUtilisateursService();

            $platsSelectionnes = [];
            $prixTotal = 0;

            if (!empty($_POST['plats_ids'])) {
                foreach ($_POST['plats_ids'] as $id) {
                    $plat = $platService->getPlat($id);
                    if ($plat) {
                        $platsSelectionnes[] = $plat;
                        $prixTotal += $plat['prix'];
                    }
                }
            }

            $data = [
                "nom" => $_POST['nom'],
                "createurId" => $_SESSION['user_id'] ?? 0,
                "createurNom" => $_SESSION['user_nom'] ?? 'Anonyme',
                "dateCreation" => date('Y-m-d'),
                "dateMiseAJour" => date('Y-m-d'),
                "plats" => $platsSelectionnes,
                "prixTotal" => $prixTotal
            ];

            $menuService->saveMenu($data);
            header('Location: /index.php?url=menus/index');
            exit();
        }
    }
}