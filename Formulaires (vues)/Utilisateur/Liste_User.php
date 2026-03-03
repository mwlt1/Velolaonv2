<?php
// Vue de liste des utilisateurs/usagers
// Supporte 2 formats :
// - $utilisateurs = tableau d'objets (Utilisateur) avec getters
// - $utilisateurs = tableau associatif (fetchAll(PDO::FETCH_ASSOC))

// Compat: si ton contrôleur envoie encore $usagers
if (!isset($utilisateurs) && isset($usagers)) {
    $utilisateurs = $usagers;
}

// Petite fonction helper : récupère une valeur soit depuis un objet, soit depuis un tableau
function v($row, string $getter, array $keys = []) {
    // Objet avec getter
    if (is_object($row) && method_exists($row, $getter)) {
        return $row->$getter();
    }
    // Tableau associatif
    if (is_array($row)) {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row)) return $row[$k];
        }
    }
    return '';
}

function idUtilisateur($row): string {
    // On tente plusieurs noms possibles côté objet/tableau
    $id = v($row, 'getIdUtilisateur', ['idUtilisateur','id_utilisateur']);
    if ($id === '') $id = v($row, 'getIdUsager', ['idUsager','id_usager']); // au cas où
    return (string)$id;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des usagers</title>
</head>
<body>
    <h1>Liste des usagers</h1>

    <p>
        <a href="index.php?controller=utilisateur&amp;action=ajout">Ajouter un usager</a>
    </p>

    <?php if (empty($utilisateurs)): ?>
        <p>Aucun usager enregistré pour le moment.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>ID</th><th>Nom</th><th>Prénom</th><th>Adresse</th><th>Code postale</th><th>Ville</th><th>Email</th><th>Téléphone</th>
            </tr>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <?php
                        $id = idUtilisateur($u);

                        // Champs (objets Utilisateur OU tableaux)
                        $nom       = v($u, 'getNomUtilisateur', ['nom_utilisateur','nomUtilisateur','nom']);
                        $prenom    = v($u, 'getPrenomUtilisateur', ['prenom_utilisateur','prenomUtilisateur','prenom']);
                        $adresse   = v($u, 'getAdresseUtilisateur', ['adresse_utilisateur','adresseUtilisateur','adresse','rue']);
                        $cp        = v($u, 'getCpUtilisateur', ['cp_utilisateur','cpUtilisateur','cp','code_postal']);
                        $ville     = v($u, 'getVilleUtilisateur', ['ville_utilisateur','villeUtilisateur','ville']);
                        $email     = v($u, 'getEmailUtilisateur', ['email_utilisateur','emailUtilisateur','email']);
                        $telephone = v($u, 'getTelephoneUtilisateur', ['telephone_utilisateur','telephoneUtilisateur','telephone']);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($id) ?></td>
                        <td><?= htmlspecialchars((string)$nom) ?></td>
                        <td><?= htmlspecialchars((string)$prenom) ?></td>
                        <td><?= htmlspecialchars((string)$adresse) ?></td>
                        <td><?= htmlspecialchars((string)$cp) ?></td>
                        <td><?= htmlspecialchars((string)$ville) ?></td>
                        <td><?= htmlspecialchars((string)$email) ?></td>
                        <td><?= htmlspecialchars((string)$telephone) ?></td>
                        <td>
                            <a href="index.php?controller=utilisateur&amp;action=modifier&amp;idUtilisateur=<?= urlencode($id) ?>">Modifier</a>
                            |
                            <!-- Supprimer : idéalement en POST + CSRF, mais ici on garde le lien pour rester simple -->
                            <a href="index.php?controller=utilisateur&amp;action=supprimer&amp;idUtilisateur=<?= urlencode($id) ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>