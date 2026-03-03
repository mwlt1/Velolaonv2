<!DOCTYPE html><html><body>
<h1>Ajouter un log utilisateur</h1>

<form method="POST" action="index.php?action=addLogUtilisateur">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Date/Heure :</label>
  <input type="datetime-local" name="DateHeureLogU" required><br>

  <label>Adresse IP :</label>
  <input type="text" name="adresseIPLogU" required><br>

  <label>Succès (0/1) :</label>
  <input type="number" name="succesLogU" min="0" max="1" required><br>

  <label>ID Utilisateur :</label>
  <input type="number" name="idUtilisateur" min="1" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
