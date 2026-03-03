<?php
// Formulaire d'ajout d'un usager
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un usager</title>
</head>
<body>
    <h1>Ajouter un usager</h1>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="prenom">Prénom :</label><br>
        <input type="text" id="prenom" name="prenom" required><br><br>

        <label for="rue">Rue :</label><br>
        <input type="text" id="rue" name="rue" required><br><br>

        <label for="complementAdresse">Complément d'adresse :</label><br>
        <input type="text" id="complementAdresse" name="complementAdresse"><br><br>

        <label for="cp">Code postal :</label><br>
        <input type="text" id="cp" name="cp" required><br><br>

        <label for="ville">Ville :</label><br>
        <input type="text" id="ville" name="ville" required><br><br>

        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="telephone">Téléphone :</label><br>
        <input type="text" id="telephone" name="telephone"><br><br>

        <label for="motDePasse">Mot de passe :</label><br>
        <input type="password" id="motDePasse" name="motDePasse" required><br><br>

        <label for="typeAbonnement">Type d'abonnement :</label><br>
        <select id="typeAbonnement" name="typeAbonnement" required>
            <option value="">-- Sélectionnez --</option>
            <option value="Occasionnel">Occasionnel</option>
            <option value="Mensuel">Mensuel</option>
            <option value="Annuel">Annuel</option>
        </select><br><br>

        <label for="dateDebutAbonnement">Date de début d'abonnement :</label><br>
        <input type="date" id="dateDebutAbonnement" name="dateDebutAbonnement" required><br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <p>
        <a href="index.php?controller=utilisateur&amp;action=liste">Retour à la liste des usagers</a>
    </p>
</body>
</html>
