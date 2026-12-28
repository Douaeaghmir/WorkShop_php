<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="boite">
        <h1>Se connecter</h1>
        <form action="profil.php" method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <p>Pas de compte ? <a href="register.php">Créer un compte</a></p>
    </div>
</body>
</html>
