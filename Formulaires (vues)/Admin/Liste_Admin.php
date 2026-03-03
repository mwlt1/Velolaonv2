<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>VéloLaon</title>
</head>
<body>

<h1>Liste des admins</h1>

<!-- Bouton Ajouter toujours visible -->
<p>
    <a href="index.php?controller=admin&action=ajout">
        <button>Ajouter un admin</button>
    </a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Pseudo</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($admins)): ?>
        <?php foreach ($admins as $admin): ?>
            <?php
                $id = $admin->idAdmin ?? ($admin->getIdAdmin() ?? '');
                $pseudo = $admin->pseudo ?? ($admin->getPseudo() ?? '');
            ?>
            <tr>
                <td><?= htmlspecialchars($id) ?></td>
                <td><?= htmlspecialchars($pseudo) ?></td>
                <td>
                    <a href="index.php?controller=admin&action=modifier&idAdmin=<?= urlencode($id) ?>">
                        <button> Modifier</button>
                    </a>

                    <a href="index.php?controller=admin&action=supprimer&idAdmin=<?= urlencode($id) ?>">
                        <button>Supprimer</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">Aucun admin enregistré.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>