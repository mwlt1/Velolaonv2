<!DOCTYPE html><html><body>
<h1>Ajouter une station</h1>

<form method="POST" action="index.php?action=addStation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Nom :</label>
  <input type="text" name="nomStation" required><br>

  <label>Latitude :</label>
  <input type="number" step="0.000001" name="coordoGPSLatitude" required><br>

  <label>Longitude :</label>
  <input type="number" step="0.000001" name="coordoGPSLongitude" required><br>

  <label>Emplacements total :</label>
  <input type="number" min="0" name="nbEmplacementsTotal" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
