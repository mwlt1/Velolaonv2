<!DOCTYPE html><html><body>
<h1>Modifier un log utilisateur</h1>

<form method="POST" action="index.php?action=editLogUtilisateur">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <input type="hidden" name="idLog" value="<?= htmlspecialchars($logutilisateur->idLog) ?>">

  <label>Date/Heure :</label>
  <input type="datetime-local" name="DateHeureLogU"
         value="<?= date('Y-m-d\TH:i', strtotime($logutilisateur->DateHeureLogU)) ?>" required><br>

  <label>Adresse IP :</label>
  <input type="text" name="adresseIPLogU" value="<?= htmlspecialchars($logutilisateur->adresseIPLogU) ?>" required><br>

  <label>Succès (0/1) :</label>
  <input type="number" name="succesLogU" min="0" max="1"
         value="<?= htmlspecialchars($logutilisateur->succesLogU) ?>" required><br>

  <label>ID Utilisateur :</label>
  <input type="number" name="idUtilisateur" min="1"
         value="<?= htmlspecialchars($logutilisateur->idUtilisateur) ?>" required><br><br>

  <button type="submit">Enregistrer</button>
</form>
</body></html>
