<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Mes Commandes</h2>
    <a href="/index.php?url=commandes/create"> + Passer une nouvelle commande</a>

    <table>
        <thead>
        <tr style="background-color: #f2f2f2;">
            <th>ID</th>
            <th>Date Commande</th>
            <th>Adresse de Livraison</th>
            <th>Date Prévue</th>
            <th>Détails (Menus)</th>
            <th>Prix Total</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($commandes as $commande): ?>
            <tr>
                <td>#<?= htmlspecialchars($commande['id']) ?></td>
                <td><?= htmlspecialchars($commande['dateCommande']) ?></td>
                <td><?= htmlspecialchars($commande['adresseLivraison']) ?></td>
                <td><?= htmlspecialchars($commande['dateLivraison']) ?></td>
                <td>
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($commande['lignes'] as $ligne): ?>
                            <li>
                                <?= htmlspecialchars($ligne['menuNom']) ?>
                                (x<?= $ligne['quantite'] ?>)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </td>
                <td style="font-weight: bold;"><?= number_format($commande['prixTotal'], 2) ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php include __DIR__ . '/../layouts/footer.php'; ?>