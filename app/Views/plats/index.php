<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Plats disponibles</h2>
    <div class="container">
        <?php if (!empty($plats)): ?>
            <?php foreach ($plats as $plat): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($plat['nom']) ?></h3>
                    <p><?= htmlspecialchars($plat['description']) ?></p>
                    <p><strong>Prix : <?= $plat['prix'] ?> €</strong></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun plat disponible pour le moment.</p>
        <?php endif; ?>
    </div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>