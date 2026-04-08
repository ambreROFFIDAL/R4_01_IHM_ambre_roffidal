<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/config.php';
require_once '../core/Router.php';

// On n'inclut que les services dont on est SÛR de l'existence et du nom
require_once '../app/Services/MenuService.php';
require_once '../app/Services/PlatsUtilisateursService.php';
require_once '../app/Services/CommandeService.php';

// Si tu as besoin de l'API utilisateur et que le fichier s'appelle différemment,
// vérifie le nom dans ton dossier (ex: UtilisateurService.php ?)
// Sinon, laisse ces 3 là pour l'instant.

$url = $_GET['url'] ?? 'plats/index';
$router = new Router();
$router->dispatch($url);