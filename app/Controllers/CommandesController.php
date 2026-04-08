<?php
class CommandesController {

    public function index() {
        $service = new CommandeService();
        $commandes = $service->getCommandes();
        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/commandes/index.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    public function create() {
        // On récupère les menus existants (Port 3004) pour les proposer
        $menuService = new MenuService();
        $menus = $menuService->getMenus();

        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/commandes/create.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $menuService = new MenuService();
            $commandeService = new CommandeService();

            $lignes = [];
            $prixTotalGlobal = 0;

            // On récupère tous les menus pour avoir leurs prix et noms
            $tousLesMenus = $menuService->getMenus();

            foreach ($_POST['quantites'] as $menuId => $quantite) {
                if ($quantite > 0) {
                    // Trouver le menu correspondant
                    foreach ($tousLesMenus as $m) {
                        if ($m['id'] == $menuId) {
                            $prixLigne = $m['prixTotal'] * $quantite;
                            $lignes[] = [
                                "menuId" => (int)$menuId,
                                "menuNom" => $m['nom'],
                                "quantite" => (int)$quantite,
                                "prixUnitaire" => $m['prixTotal'],
                                "prixLigne" => $prixLigne
                            ];
                            $prixTotalGlobal += $prixLigne;
                            break;
                        }
                    }
                }
            }

            // Préparation de la commande finale
            $nouvelleCommande = [
                "abonneId" => $_SESSION['user_id'] ?? 1,
                "dateCommande" => date('Y-m-d\TH:i:s'),
                "adresseLivraison" => $_POST['adresseLivraison'],
                "dateLivraison" => $_POST['dateLivraison'],
                "lignes" => $lignes,
                "prixTotal" => $prixTotalGlobal
            ];

            $commandeService->saveCommande($nouvelleCommande);
            header('Location: /index.php?url=commandes/index');
            exit();
        }
    }
}