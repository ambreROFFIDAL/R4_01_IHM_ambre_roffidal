<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Liste des Menus</h2>
    <a href="/menus/create"> + Créer un nouveau menu</a>
    <ul>
        <?php foreach ($menus as $menu): ?>
            <li>
                <strong><?= htmlspecialchars($menu['nom']) ?></strong>
                créé par <em><?= htmlspecialchars($menu['createurNom']) ?></em>
                (le <?= htmlspecialchars($menu['dateCreation']) ?>)
                - <strong>Prix : <?= $menu['prixTotal'] ?> €</strong>
                <br>
                <small>Plats :
                    <?php
                    $nomsPlats = array_column($menu['plats'], 'nom');
                    echo implode(', ', $nomsPlats);
                    ?>
                </small>
            </li>
            <br>
        <?php endforeach; ?>
    </ul>

<?php include __DIR__ . '/../layouts/footer.php'; ?>