<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="boite">
        <h1>Mon profil</h1>
        <form action="profil.php" method="post">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="Martin" required>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="Léa" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="lea.martin@example.com" required>
            <label for="formation">Formation</label>
            <select id="formation" name="formation" required>
                <option value="">Choisir une formation</option>
                <option value="1" selected>Développement web</option>
                <option value="2">Design graphique</option>
                <option value="3">Data</option>
                <option value="4">Cybersécurité</option>
            </select>
            <p>Dernière connexion : 29/12/2026 à 09:42</p>
            <button type="submit">Modifier</button>
        </form>
        <a class="danger" href="supprimer.php">Supprimer mon compte</a>
        <p><a href="login.php">Se déconnecter</a></p>
    </div>
</body>
</html>
