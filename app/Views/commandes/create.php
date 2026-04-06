<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Passer une commande</h2>
    <form action="/commandes/create" method="post">
        <label>ID Abonné (Simulation) :</label><br>
        <input type="number" name="id_user" required><br><br>

        <label>Choisir un menu :</label><br>
        <select name="menus[0][id_menu]">
            <?php foreach ($menus as $menu): ?>
                <option value="<?= $menu['id'] ?>">Menu de <?= htmlspecialchars($menu['nom_createur']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="menus[0][quantite]" value="1" min="1"> (Quantité) [cite: 19]<br><br>

        <label>Date de livraison souhaitée :</label><br>
        <input type="date" name="date_livraison" required><br><br>

        <label>Adresse de livraison :</label><br>
        <textarea name="adresse" required></textarea><br><br>

        <button type="submit">Valider et payer à la livraison</button> [cite: 13]
    </form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
