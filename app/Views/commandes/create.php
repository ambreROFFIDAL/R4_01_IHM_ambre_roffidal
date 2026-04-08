
    <h2>Passer une commande</h2>

    <form action="/index.php?url=commandes/store" method="post">
        <label>Adresse de livraison :</label><br>
        <input type="text" name="adresseLivraison" required><br><br>

        <label>Date de livraison souhaitée :</label><br>
        <input type="date" name="dateLivraison" required><br><br>

        <h3>Choisissez vos menus :</h3>
        <table border="1">
            <thead>
            <tr>
                <th>Menu</th>
                <th>Prix Unitaire</th>
                <th>Quantité</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($menus as $menu): ?>
                <tr>
                    <td><?= htmlspecialchars($menu['nom']) ?></td>
                    <td><?= $menu['prixTotal'] ?> €</td>
                    <td>
                        <input type="number" name="quantites[<?= $menu['id'] ?>]" value="0" min="0" >
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <br>
        <button type="submit">
            Valider la commande
        </button>
    </form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>