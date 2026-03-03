<!DOCTYPE html><html><body>
<h1>Supprimer une habilitation</h1>

<p>Confirmer la suppression de l’habilitation ID <?= htmlspecialchars($habilitation->idHabilitation) ?> ?</p>

<form method="POST" action="index.php?action=deleteHabilitation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idHabilitation" value="<?= htmlspecialchars($habilitation->idHabilitation) ?>">
  <button type="submit" onclick="return confirm('Supprimer cette habilitation ?');">Supprimer</button>
  <a href="index.php?action=listHabilitation">Annuler</a>
</form>
</body></html>
