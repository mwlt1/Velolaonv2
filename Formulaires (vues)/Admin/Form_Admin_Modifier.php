<!DOCTYPE html><html><body>
<h1>Modifier un admin</h1>

<form method="POST" action="index.php?action=editAdmin">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idAdmin" value="<?= htmlspecialchars($admin->idAdmin) ?>">

  <label>Pseudo :</label>
  <input type="text" name="pseudo" value="<?= htmlspecialchars($admin->pseudo) ?>" required><br>

  <label>Mot de passe :</label>
  <input type="password" name="mdpAdmin" value="<?= htmlspecialchars($admin->mdpAdmin) ?>" required><br>

  <label>Hash :</label>
  <input type="text" name="hashAdmin" value="<?= htmlspecialchars($admin->hashAdmin) ?>" required><br>

  <label>Sel :</label>
  <input type="text" name="selAdmin" value="<?= htmlspecialchars($admin->selAdmin) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
