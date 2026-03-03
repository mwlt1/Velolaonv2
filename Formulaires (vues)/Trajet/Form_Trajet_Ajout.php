<!DOCTYPE html><html><body>
<h1>Ajouter un trajet</h1>

<form method="POST" action="index.php?action=addTrajet">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Date/Heure début :</label>
  <input type="datetime-local" name="dateHeureDebut" required><br>

  <label>Date/Heure fin :</label>
  <input type="datetime-local" name="dateHeureFin" required><br>

  <label>Coût trajet (€) :</label>
  <input type="number" step="0.01" name="coutTrajet" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
