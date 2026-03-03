<!DOCTYPE html><html><body>
<h1>Supprimer un log admin</h1>

<p>Confirmer la suppression du log admin ID <?= htmlspecialchars($logadmin->idLogAdmin) ?> ?</p>

<form method="POST" action="index.php?action=deleteLogAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idLogAdmin" value="<?= htmlspecialchars($logadmin->idLogAdmin) ?>">
  <button type="submit" onclick="return confirm('Supprimer ce log admin ?');">Supprimer</button>
  <a href="index.php?action=listLogAdmin">Annuler</a>
</form>
</body></html>
