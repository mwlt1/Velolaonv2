<!DOCTYPE html><html><body>
<h1>Modifier un log admin</h1>

<form method="POST" action="index.php?action=editLogAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idLogAdmin" value="<?= htmlspecialchars($logadmin->idLogAdmin) ?>">

  <label>Date/Heure :</label>
  <input type="datetime-local" name="DateHeureLogA"
         value="<?= date('Y-m-d\TH:i', strtotime($logadmin->DateHeureLogA)) ?>" required><br>

  <label>Adresse IP :</label>
  <input type="text" name="adresseIPLogA" value="<?= htmlspecialchars($logadmin->adresseIPLogA) ?>" required><br>

  <label>Requête envoyée (0/1) :</label>
  <input type="number" name="requeteEnvoye" min="0" max="1"
         value="<?= htmlspecialchars($logadmin->requeteEnvoye) ?>" required><br>

  <label>Action :</label>
  <input type="text" name="action" value="<?= htmlspecialchars($logadmin->action) ?>" required><br>

  <label>ID Admin :</label>
  <input type="number" name="idAdmin" min="1" value="<?= htmlspecialchars($logadmin->idAdmin) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
