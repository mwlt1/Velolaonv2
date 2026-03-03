<?php
// Vue de modification d'un usager
// Attendu : une variable $usager (objet Usager) fournie par le contrôleur.

if (!isset($usager)) {
    die('Aucun usager à modifier.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un usager</title>
</head>
<body>
    <h1>Modifier un usager</h1>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="idUsager" value="<?= htmlspecialchars($usager->getIdUsager()) ?>">

        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($usager->getNom()) ?>" required><br><br>

        <label for="prenom">Prénom :</label><br>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($usager->getPrenom()) ?>" required><br><br>

        <label for="rue">Rue :</label><br>
        <input type="text" id="rue" name="rue" value="<?= htmlspecialchars($usager->getRue()) ?>" required><br><br>

        <label for="complementAdresse">Complément d'adresse :</label><br>
        <input type="text" id="complementAdresse" name="complementAdresse" value="<?= htmlspecialchars($usager->getComplementAdresse()) ?>"><br><br>

        <label for="cp">Code postal :</label><br>
        <input type="text" id="cp" name="cp" value="<?= htmlspecialchars($usager->getCp()) ?>" required><br><br>

        <label for="ville">Ville :</label><br>
        <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($usager->getVille()) ?>" required><br><br>

        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($usager->getEmail()) ?>" required><br><br>

        <label for="telephone">Téléphone :</label><br>
        <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($usager->getTelephone()) ?>"><br><br>

        <label for="motDePasse">Nouveau mot de passe (laisser vide pour ne pas changer) :</label><br>
        <input type="password" id="motDePasse" name="motDePasse"><br><br>

        <label for="typeAbonnement">Type d'abonnement :</label><br>
        <select id="typeAbonnement" name="typeAbonnement" required>
            <?php $type = $usager->getTypeAbonnement(); ?>
            <option value="Occasionnel" <?= $type === 'Occasionnel' ? 'selected' : '' ?>>Occasionnel</option>
            <option value="Mensuel" <?= $type === 'Mensuel' ? 'selected' : '' ?>>Mensuel</option>
            <option value="Annuel" <?= $type === 'Annuel' ? 'selected' : '' ?>>Annuel</option>
        </select><br><br>

        <label for="dateDebutAbonnement">Date de début d'abonnement :</label><br>
        <input type="date" id="dateDebutAbonnement" name="dateDebutAbonnement" value="<?= htmlspecialchars($usager->getDateDebutAbonnement()) ?>" required><br><br>

        <label for="actif">Compte actif :</label>
        <input type="checkbox" id="actif" name="actif" value="1" <?= $usager->getActif() ? 'checked' : '' ?>><br><br>

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <p>
        <a href="index.php?controller=utilisateur&amp;action=liste">Retour à la liste des usagers</a>
    </p>
</body>
</html>
