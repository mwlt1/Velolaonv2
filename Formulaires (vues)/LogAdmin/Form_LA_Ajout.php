<!DOCTYPE html><html><body>
<h1>Ajouter un log admin</h1>

<form method="POST" action="index.php?action=addLogAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Date/Heure :</label>
  <input type="datetime-local" name="DateHeureLogA" required><br>

  <label>Adresse IP :</label>
  <input type="text" name="adresseIPLogA" required><br>

  <label>Requête envoyée (0/1) :</label>
  <input type="number" name="requeteEnvoye" min="0" max="1" required><br>

  <label>Action :</label>
  <input type="text" name="action" required><br>

  <label>ID Admin :</label>
  <input type="number" name="idAdmin" min="1" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
