<!DOCTYPE html><html><body>
<h1>Supprimer une station</h1>

<p>Confirmer la suppression de la station ID <?= htmlspecialchars($station->idStation) ?> ?</p>

<form method="POST" action="index.php?action=deleteStation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idStation" value="<?= htmlspecialchars($station->idStation) ?>">
  <button type="submit" onclick="return confirm('Supprimer cette station ?');">Supprimer</button>
  <a href="index.php?action=listStation">Annuler</a>
</form>
</body></html>
