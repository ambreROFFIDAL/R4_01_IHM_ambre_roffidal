
    <h2>Créer un nouveau Menu</h2>

    <form action="/index.php?url=menus/store" method="post">
        <label>Nom du Menu :</label><br>
        <input type="text" name="nom" required><br><br>

        <h3>Sélectionnez les plats :</h3>
        <?php foreach ($plats as $plat): ?>
            <div>
                <input type="checkbox" name="plats_ids[]" value="<?= $plat['id'] ?>">
                <label><?= htmlspecialchars($plat['nom']) ?> (<?= $plat['prix'] ?> €)</label>
            </div>
        <?php endforeach; ?>

        <br>
        <button type="submit">Enregistrer le menu</button>
    </form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>