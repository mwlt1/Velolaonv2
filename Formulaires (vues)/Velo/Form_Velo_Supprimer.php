<!DOCTYPE html><html><body>
<h1>Supprimer un vélo</h1>

<p>Confirmer la suppression du vélo ID <?= htmlspecialchars($velo->idVelo) ?> ?</p>

<form method="POST" action="index.php?action=deleteVelo">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idVelo" value="<?= htmlspecialchars($velo->idVelo) ?>">
  <button type="submit" onclick="return confirm('Supprimer ce vélo ?');">Supprimer</button>
  <a href="index.php?action=listVelo">Annuler</a>
</form>
</body></html>
