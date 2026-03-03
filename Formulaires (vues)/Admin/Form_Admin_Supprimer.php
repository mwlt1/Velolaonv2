<!DOCTYPE html><html><body>
<h1>Supprimer un admin</h1>

<p>Confirmer la suppression de l’admin ID <?= htmlspecialchars($admin->idAdmin) ?> ?</p>

<form method="POST" action="index.php?action=deleteAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idAdmin" value="<?= htmlspecialchars($admin->idAdmin) ?>">
  <button type="submit" onclick="return confirm('Supprimer cet admin ?');">Supprimer</button>
  <a href="index.php?action=listAdmin">Annuler</a>
</form>
</body></html>
