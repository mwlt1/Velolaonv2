<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>VéloLaon</title>
</head>
<body>

<h1>Liste des abonnements</h1>

<p>
    <a href="index.php?controller=abonnement&amp;action=ajout">Ajouter un abonnement</a>
</p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Début</th>
        <th>Fin</th>
        <th>Prix</th>
        <th>Temps gratuit</th>
        <th>Actions</th>
    </tr>

    <?php if (empty($abonnements)): ?>
        <tr><td colspan="7">Aucun abonnement trouvé.</td></tr>
    <?php else: ?>
        <?php foreach ($abonnements as $abonnement): ?>
            <tr>
                <td><?= htmlspecialchars((string)($abonnement->idAbo ?? $abonnement->getIdAbo() ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($abonnement->nomAbo ?? $abonnement->getNomAbo() ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($abonnement->Datedebut ?? $abonnement->getDatedebut() ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($abonnement->Datefin ?? $abonnement->getDatefin() ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($abonnement->tarifAbo ?? $abonnement->getTarifAbo() ?? '')) ?> €</td>
                <td><?= htmlspecialchars((string)($abonnement->tempsfree ?? $abonnement->getTempsfree() ?? '')) ?> min</td>
                <td>
                    <?php $id = (string)($abonnement->idAbo ?? $abonnement->getIdAbo() ?? ''); ?>
                    <a href="index.php?controller=abonnement&amp;action=modifier&amp;idAbo=<?= urlencode($id) ?>">Modifier</a>
                    |
                    <a href="index.php?controller=abonnement&amp;action=supprimer&amp;idAbo=<?= urlencode($id) ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>