<!DOCTYPE html><html><body>
<h1>Modifier une habilitation</h1>

<form method="POST" action="index.php?action=editHabilitation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idHabilitation" value="<?= htmlspecialchars($habilitation->idHabilitation) ?>">

  <label>Rôle :</label>
  <input type="text" name="role" value="<?= htmlspecialchars($habilitation->role) ?>" required><br>

  <label>Niveau :</label>
  <input type="number" name="niveauHabilitation" min="0"
         value="<?= htmlspecialchars($habilitation->niveauHabilitation) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
