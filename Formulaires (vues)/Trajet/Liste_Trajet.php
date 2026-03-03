<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>VéloLaon</title>
</head>
<body>

<h1>Liste des trajets</h1>

<!-- Bouton Ajouter toujours visible -->
<p>
    <a href="index.php?controller=trajet&action=ajout">
        <button>Ajouter un trajet</button>
    </a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Début</th>
        <th>Fin</th>
        <th>Coût</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($trajets)): ?>
        <?php foreach ($trajets as $trajet): ?>
            <?php
                $id = $trajet->idTrajet ?? ($trajet->getIdTrajet() ?? '');
                $debut = $trajet->dateHeureDebut ?? ($trajet->getDateHeureDebut() ?? '');
                $fin = $trajet->dateHeureFin ?? ($trajet->getDateHeureFin() ?? '');
                $cout = $trajet->coutTrajet ?? ($trajet->getCoutTrajet() ?? '');
            ?>
            <tr>
                <td><?= htmlspecialchars($id) ?></td>
                <td><?= htmlspecialchars($debut) ?></td>
                <td><?= htmlspecialchars($fin) ?></td>
                <td><?= htmlspecialchars($cout) ?> €</td>
                <td>
                    <a href="index.php?controller=trajet&action=modifier&idTrajet=<?= urlencode($id) ?>">
                        <button>Modifier</button>
                    </a>

                    <a href="index.php?controller=trajet&action=supprimer&idTrajet=<?= urlencode($id) ?>">
                        <button>Supprimer</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Aucun trajet enregistré.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>