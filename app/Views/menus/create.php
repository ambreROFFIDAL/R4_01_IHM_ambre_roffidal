<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Composer un menu</h2>
    <form action="/menus/create" method="post">
        <label>Votre nom :</label><br>
        <input type="text" name="auteur" required><br><br>

        <label>Sélectionnez les plats :</label><br>
        <?php foreach ($plats as $plat): ?>
            <input type="checkbox" name="plats_selectionnes[]" value="<?= $plat['id'] ?>">
            <?= htmlspecialchars($plat['nom']) ?> (<?= $plat['prix'] ?>€)<br>
        <?php endforeach; ?>

        <br>
        <button type="submit">Enregistrer le menu</button>
    </form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>