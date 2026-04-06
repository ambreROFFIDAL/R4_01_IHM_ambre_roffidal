<?php
// public/index.php
session_start();

require_once '../config/config.php';
require_once '../core/Router.php';

// On récupère l'url via le paramètre GET (puisque le .htaccess est ignoré)
$url = $_GET['url'] ?? 'plats/index';

$router = new Router();
$router->dispatch($url);