<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Repas Domicile</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav>
    <a href="/index.php?url=plats/index">Plats</a> |
    <a href="/index.php?url=menus/index">Menus</a> |
    <a href="/index.php?url=commandes/index">Commandes</a>
    <span style="float:right">
    <?php if (isset($_SESSION['user_nom'])): ?>
        Bienvenue, <?= htmlspecialchars($_SESSION['user_prenom']) ?>
        | <a href="/index.php?url=auth/logout">Déconnexion</a> <?php else: ?>
        <a href="/index.php?url=auth/index">Se connecter</a> <?php endif; ?>
</span>
</nav>
<hr>