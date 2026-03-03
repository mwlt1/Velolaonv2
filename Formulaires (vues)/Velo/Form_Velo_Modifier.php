<!DOCTYPE html><html><body>
<h1>Modifier un vélo</h1>

<form method="POST" action="index.php?action=editVelo">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idVelo" value="<?= htmlspecialchars($velo->idVelo) ?>">

  <label>État :</label>
  <input type="text" name="etatVelo" value="<?= htmlspecialchars($velo->etatVelo) ?>" required><br>

  <label>Date mise en service :</label>
  <input type="date" name="dateMiseEnService"
         value="<?= date('Y-m-d', strtotime($velo->dateMiseEnService)) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
