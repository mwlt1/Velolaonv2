<!DOCTYPE html>
<html>
<body>
    <h1>Modifier l’abonnement</h1>

    <form method="POST" action="index.php?action=modifierAbonnement">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="idAbo" value="<?= htmlspecialchars($abonnement->idAbo) ?>">

        <label>Nom de l’abonnement :</label>
        <input type="text" name="nomAbo"
               value="<?= htmlspecialchars($abonnement->nomAbo) ?>" required><br>

        <label>Date de début :</label>
        <input type="datetime-local" name="Datedebut"
               value="<?= date('Y-m-d\TH:i', strtotime($abonnement->Datedebut)) ?>" required><br>

        <label>Date de fin :</label>
        <input type="datetime-local" name="Datefin"
               value="<?= date('Y-m-d\TH:i', strtotime($abonnement->Datefin)) ?>" required><br>

        <label>Tarif par minute(s) (€) :</label>
        <input type="number" name="tarifminutes" min="0"
               value="<?= htmlspecialchars($abonnement->tarifminutes) ?>" required><br>

        <label>Prix de l’abonnement (€) :</label>
        <input type="number" name="tarifAbo" min="0"
               value="<?= htmlspecialchars($abonnement->tarifAbo) ?>" required><br>

        <label>Temps gratuit (minutes) :</label>
        <input type="number" name="tempsfree" min="0"
               value="<?= htmlspecialchars($abonnement->tempsfree) ?>" required><br><br>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
