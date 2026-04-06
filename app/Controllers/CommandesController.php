<?php
require_once '../app/Services/CommandeService.php';
require_once '../app/Services/MenuService.php';

class CommandesController {
    public function index() {
        $service = new CommandeService();
        $commandes = $service->getCommandes();
        require_once '../app/Views/commandes/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $service = new CommandeService();

            // Calcul du prix total au moment de la commande
            $total = 0;
            foreach ($_POST['menus'] as $m) {
                $total += $m['prix_unitaire'] * $m['quantite'];
            }

            $commande = [
                'id_abonne' => $_POST['id_user'],
                'menus' => $_POST['menus'],
                'date_commande' => date('Y-m-d H:i:s'), // Enregistre la date de commande
                'date_livraison' => $_POST['date_livraison'],
                'adresse_livraison' => $_POST['adresse'],
                'prix_total' => $total
            ];

            $service->postCommande($commande);
            header('Location: /commandes/index');
        } else {
            $menuService = new MenuService();
            $menus = $menuService->getMenus();
            require_once '../app/Views/commandes/create.php';
        }
    }
}