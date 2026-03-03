<!DOCTYPE html><html><body>
<h1>Modifier une station</h1>

<form method="POST" action="index.php?action=editStation">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idStation" value="<?= htmlspecialchars($station->idStation) ?>">

  <label>Nom :</label>
  <input type="text" name="nomStation" value="<?= htmlspecialchars($station->nomStation) ?>" required><br>

  <label>Latitude :</label>
  <input type="number" step="0.000001" name="coordoGPSLatitude" value="<?= htmlspecialchars($station->coordoGPSLatitude) ?>" required><br>

  <label>Longitude :</label>
  <input type="number" step="0.000001" name="coordoGPSLongitude" value="<?= htmlspecialchars($station->coordoGPSLongitude) ?>" required><br>

  <label>Emplacements total :</label>
  <input type="number" min="0" name="nbEmplacementsTotal" value="<?= htmlspecialchars($station->nbEmplacementsTotal) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
