<?php include __DIR__ . '/../layouts/header.php'; ?>

    <h2>Identification</h2>
    <form action="/index.php?url=auth/login" method="post"> <label>Prénom :</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <button type="submit">Se connecter</button>
    </form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>