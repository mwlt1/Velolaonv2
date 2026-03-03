<html>
<head><title>VéloLaon</title></head>
<body>
<h1>Liste des habilitations</h1>

<table border="1">
<tr>
    <th>ID</th><th>Rôle</th><th>Niveau</th><th>Action</th>
</tr>

<?php foreach ($habilitations as $habilitation): ?>
<tr>
    <td><?= htmlspecialchars($habilitation->idHabilitation) ?></td>
    <td><?= htmlspecialchars($habilitation->role) ?></td>
    <td><?= htmlspecialchars($habilitation->niveauHabilitation) ?></td>
    <td>
        <a href="index.php?action=editHabilitation&id=<?= $habilitation->idHabilitation ?>">Modifier</a>
        <a href="index.php?action=addHabilitation">Ajouter</a>
        <a href="index.php?action=deleteHabilitation&id=<?= $habilitation->idHabilitation ?>&csrf_token=<?= urlencode($_SESSION['csrf_token']) ?>"
           onclick="return confirm('Supprimer cette habilitation ?');">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
