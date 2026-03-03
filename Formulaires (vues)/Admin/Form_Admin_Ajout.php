<!DOCTYPE html><html><body>
<h1>Ajouter un admin</h1>

<form method="POST" action="index.php?action=addAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

  <label>Pseudo :</label>
  <input type="text" name="pseudo" required><br>

  <label>Mot de passe :</label>
  <input type="password" name="mdpAdmin" required><br>

  <label>Hash :</label>
  <input type="text" name="hashAdmin" required><br>

  <label>Sel :</label>
  <input type="text" name="selAdmin" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
