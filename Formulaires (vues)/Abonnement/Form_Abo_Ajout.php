<!DOCTYPE html>
<html>
<body>
    <h1>Ajouter un abonnement</h1>

    <form method="POST" action="index.php?action=ajouterAbonnement">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <label>Nom de l’abonnement :</label>
        <input type="text" name="nomAbo" required><br>

        <label>Date de début :</label>
        <input type="datetime-local" name="Datedebut" required><br>

        <label>Date de fin :</label>
        <input type="datetime-local" name="Datefin" required><br>

        <label>Tarif par minute (€) :</label>
        <input type="number" name="tarifminutes" min="0" required><br>

        <label>Prix de l’abonnement (€) :</label>
        <input type="number" name="tarifAbo" min="0" required><br>

        <label>Temps gratuit (minutes) :</label>
        <input type="number" name="tempsfree" min="0" required><br><br>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
