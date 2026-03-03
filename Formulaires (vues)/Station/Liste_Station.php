<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>VéloLaon</title>
</head>
<body>

<h1>Liste des stations</h1>

<p>
    <a href="index.php?controller=station&amp;action=ajout">Ajouter une station</a>
</p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Emplacements</th>
        <th>Actions</th>
    </tr>

    <?php if (empty($stations)): ?>
        <tr>
            <td colspan="6">Aucune station trouvée.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($stations as $station): ?>
            <?php
                // Support objets avec propriétés publiques OU getters
                $id  = $station->idStation ?? ($station->getIdStation() ?? null);
                $nom = $station->nomStation ?? ($station->getNomStation() ?? '');
                $lat = $station->coordoGPSLatitude ?? ($station->getCoordoGPSLatitude() ?? '');
                $lng = $station->coordoGPSLongitude ?? ($station->getCoordoGPSLongitude() ?? '');
                $nb  = $station->nbEmplacementsTotal ?? ($station->getNbEmplacementsTotal() ?? '');
            ?>
            <tr>
                <td><?= htmlspecialchars((string)$id) ?></td>
                <td><?= htmlspecialchars((string)$nom) ?></td>
                <td><?= htmlspecialchars((string)$lat) ?></td>
                <td><?= htmlspecialchars((string)$lng) ?></td>
                <td><?= htmlspecialchars((string)$nb) ?></td>
                <td>
                    <a href="index.php?controller=station&amp;action=modifier&amp;idStation=<?= urlencode((string)$id) ?>">Modifier</a>
                    |
                    <a href="index.php?controller=station&amp;action=supprimer&amp;idStation=<?= urlencode((string)$id) ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>