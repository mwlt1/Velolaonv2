<!DOCTYPE html><html><body>
<h1>Supprimer un log utilisateur</h1>

<p>Confirmer la suppression du log utilisateur ID <?= htmlspecialchars($logutilisateur->idLog) ?> ?</p>

<form method="POST" action="index.php?action=deleteLogUtilisateur">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idLog" value="<?= htmlspecialchars($logutilisateur->idLog) ?>">
  <button type="submit" onclick="return confirm('Supprimer ce log utilisateur ?');">Supprimer</button>
  <a href="index.php?action=listLogUtilisateur">Annuler</a>
</form>
</body></html>
