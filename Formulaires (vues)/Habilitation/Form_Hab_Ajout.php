<!DOCTYPE html><html><body>
<h1>Ajouter une habilitation</h1>

<form method="POST" action="index.php?action=addHabilitation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Rôle :</label>
  <input type="text" name="role" required><br>

  <label>Niveau :</label>
  <input type="number" name="niveauHabilitation" min="0" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
