<!DOCTYPE html><html><body>
<h1>Modifier un trajet</h1>

<form method="POST" action="index.php?action=editTrajet">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idTrajet" value="<?= htmlspecialchars($trajet->idTrajet) ?>">

  <label>Date/Heure début :</label>
  <input type="datetime-local" name="dateHeureDebut"
         value="<?= date('Y-m-d\TH:i', strtotime($trajet->dateHeureDebut)) ?>" required><br>

  <label>Date/Heure fin :</label>
  <input type="datetime-local" name="dateHeureFin"
         value="<?= date('Y-m-d\TH:i', strtotime($trajet->dateHeureFin)) ?>" required><br>

  <label>Coût trajet (€) :</label>
  <input type="number" step="0.01" name="coutTrajet" value="<?= htmlspecialchars($trajet->coutTrajet) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
