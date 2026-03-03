<!DOCTYPE html>
<html>
<body>
    <h1>Supprimer l’abonnement</h1>

    <p>Tu es sur le point de supprimer cet abonnement :</p>

    <ul>
        <li><strong>ID :</strong> <?= htmlspecialchars($abonnement->idAbo) ?></li>
        <li><strong>Nom :</strong> <?= htmlspecialchars($abonnement->nomAbo) ?></li>
        <li><strong>Début :</strong> <?= htmlspecialchars($abonnement->Datedebut) ?></li>
        <li><strong>Fin :</strong> <?= htmlspecialchars($abonnement->Datefin) ?></li>
        <li><strong>Tarif/min :</strong> <?= htmlspecialchars($abonnement->tarifminutes) ?></li>
        <li><strong>Prix abo :</strong> <?= htmlspecialchars($abonnement->tarifAbo) ?></li>
        <li><strong>Temps gratuit :</strong> <?= htmlspecialchars($abonnement->tempsfree) ?></li>
    </ul>

    <form method="POST" action="index.php?action=supprimerAbonnement">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="idAbo" value="<?= htmlspecialchars($abonnement->idAbo) ?>">

        <button type="submit" onclick="return confirm('Confirmer la suppression ?');">
            Supprimer
        </button>
        <a href="index.php?action=listeAbonnement">Annuler</a>
    </form>
</body>
</html>
