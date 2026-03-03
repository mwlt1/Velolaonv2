<?php
// Vue de désactivation (soft delete) d'un usager
// Attendu : une variable $usager (objet Usager) fournie par le contrôleur.

if (!isset($usager)) {
    die('Aucun usager à désactiver.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Désactiver un usager</title>
</head>
<body>
    <h1>Désactiver un usager</h1>

    <p>
        Voulez-vous vraiment <strong>désactiver</strong> l’usager suivant ?
        (Il ne sera plus actif, mais restera présent en base pour l’historique.)
    </p>

    <ul>
        <li><strong>ID :</strong> <?= htmlspecialchars($usager->getIdUsager()) ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars($usager->getNom()) ?></li>
        <li><strong>Prénom :</strong> <?= htmlspecialchars($usager->getPrenom()) ?></li>
        <li><strong>Email :</strong> <?= htmlspecialchars($usager->getEmail()) ?></li>
        <li><strong>Type d’abonnement :</strong> <?= htmlspecialchars($usager->getTypeAbonnement()) ?></li>
        <li><strong>Date début abonnement :</strong> <?= htmlspecialchars($usager->getDateDebutAbonnement()) ?></li>
    </ul>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <input type="hidden" name="idUsager" value="<?= htmlspecialchars($usager->getIdUsager()) ?>">

        <button type="submit">Confirmer la désactivation</button>
    </form>

    <p>
        <a href="index.php?controller=utilisateur&amp;action=liste">Annuler et retourner à la liste des usagers</a>
    </p>
</body>
</html>
