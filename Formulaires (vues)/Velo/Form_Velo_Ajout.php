<!DOCTYPE html><html><body>
<h1>Ajouter un vélo</h1>

<form method="POST" action="index.php?action=addVelo">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>État :</label>
  <input type="text" name="etatVelo" required><br>

  <label>Date mise en service :</label>
  <input type="date" name="dateMiseEnService" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
