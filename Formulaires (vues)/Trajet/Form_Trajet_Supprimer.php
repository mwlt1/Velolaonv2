<!DOCTYPE html><html><body>
<h1>Supprimer un trajet</h1>

<p>Confirmer la suppression du trajet ID <?= htmlspecialchars($trajet->idTrajet) ?> ?</p>

<form method="POST" action="index.php?action=deleteTrajet">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idTrajet" value="<?= htmlspecialchars($trajet->idTrajet) ?>">
  <button type="submit" onclick="return confirm('Supprimer ce trajet ?');">Supprimer</button>
  <a href="index.php?action=listTrajet">Annuler</a>
</form>
</body></html>
