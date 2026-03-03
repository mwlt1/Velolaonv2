<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>VéloLaon</title>
</head>
<body>
<h1>Liste des vélos</h1>

<p>
    <a href="index.php?controller=velo&amp;action=ajout">Ajouter un vélo</a>
</p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>État</th>
        <th>Date mise en service</th>
        <th>Actions</th>
    </tr>

    <?php if (empty($velos)): ?>
        <tr><td colspan="4">Aucun vélo trouvé.</td></tr>
    <?php else: ?>
        <?php foreach ($velos as $velo): ?>
            <?php
                // Support objets avec propriétés publiques OU getters
                $id   = $velo->idVelo ?? ($velo->getIdVelo() ?? null);
                $etat = $velo->etatVelo ?? ($velo->getEtatVelo() ?? '');
                $date = $velo->dateMiseEnService ?? ($velo->getDateMiseEnService() ?? '');
            ?>
            <tr>
                <td><?= htmlspecialchars((string)$id) ?></td>
                <td><?= htmlspecialchars((string)$etat) ?></td>
                <td><?= htmlspecialchars((string)$date) ?></td>
                <td>
                    <a href="index.php?controller=velo&amp;action=modifier&amp;idVelo=<?= urlencode((string)$id) ?>">Modifier</a>
                    |
                    <a href="index.php?controller=velo&amp;action=supprimer&amp;idVelo=<?= urlencode((string)$id) ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
</body>
</html>