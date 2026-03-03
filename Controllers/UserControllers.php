<?php
require_once 'entities/Utilisateur.php';
require_once 'models/UtilisateurModel.php';

class UserControllers {
    private UtilisateurModel $model;

    public function __construct(PDO $connexion)
    {
        //On passe la PDO au modèle
        $this->model = new UtilisateurModel($connexion);
    }

    // ======================================================
    // ROUTEUR : alias pour correspondre à ton index.php
    // index.php attend : ajoutUtilisateur(), modifierUtilisateur(), supprimerUtilisateur()
    // ======================================================
    public function liste(): void { $this->lister(); }

    public function ajoutUtilisateur(): void { $this->ajoutUser(); }
    public function modifierUtilisateur(): void { $this->modifierUser(); }
    public function supprimerUtilisateur(): void { $this->supprimerUser(); }

    // ======================================================
    // LISTE
    // ======================================================
    public function lister(): void {
        // Optionnel : filtrer par idUtilisateur (debug / accès direct)
        $idUser = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;

        if ($idUser > 0) {
            $u = $this->model->getIdUtilisateur($idUser);
            // La vue doit recevoir $utilisateurs (pas $user)
            $usagers = $utilisateurs;
        } else {
            // ton modèle filtre déjà actif=1
            $utilisateurs = $this->model->findAll();
        }

        require 'Formulaires (vues)/Utilisateur/Liste_User.php';
    }

    // ======================================================
    // AJOUT
    // ======================================================
    public function ajoutUser(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            // Champs obligatoires BDD (NOT NULL)
            $nom        = trim($_POST['nom_utilisateur'] ?? '');
            $prenom     = trim($_POST['prenom_utilisateur'] ?? '');
            $adresse    = trim($_POST['adresse_utilisateur'] ?? '');
            $cp         = trim($_POST['cp_utilisateur'] ?? '');
            $ville      = trim($_POST['ville_utilisateur'] ?? '');
            $email      = trim($_POST['email_utilisateur'] ?? '');

            $motDePasse = trim($_POST['mdp_utilisateur'] ?? '');
            $hash       = trim($_POST['hashmdp_utilisateur'] ?? '');
            $salt       = trim($_POST['selmdp_utilisateur'] ?? '');

            // Champ optionnel (NULL autorisé)
            $telephone = (trim($_POST['telephone'] ?? '') !== '') ? trim($_POST['telephone']) : null;

            //On ne teste que les champs réellement obligatoires
            if ($nom === '' || $prenom === '' || $adresse === '' || $cp === '' || $ville === '' || $email === '' || $motDePasse === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $user = new Utilisateur($nom, $prenom, $adresse, $cp, $ville, $email, $motDePasse, $telephone);

            $this->model->insert($user);

            //Méthode existante (décommentée plus bas)
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Utilisateur/Form_User_Ajout.php';
    }

    // ======================================================
    // MODIFIER
    // ======================================================
    public function modifierUser(): void {
        $idUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;
        if ($idUtilisateur <= 0) die('ID utilisateur invalide.');

        $user = $this->model->getIdUtilisateur($idUtilisateur);
        if (!$user) die('Utilisateur introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nom     = trim($_POST['nom_utilisateur'] ?? '');
            $prenom  = trim($_POST['prenom_utilisateur'] ?? '');
            $adresse = trim($_POST['adresse_utilisateur'] ?? '');
            $cp      = trim($_POST['cp_utilisateur'] ?? '');
            $ville   = trim($_POST['ville_utilisateur'] ?? '');
            $email   = trim($_POST['email_utilisateur'] ?? '');

            // ✅ Mot de passe : si vide -> on garde l’existant
            $newMdp = trim($_POST['mdp_utilisateur'] ?? '');
            $motDePasse = ($newMdp !== '') ? $newMdp : $user->getMdpUtilisateur();

            // ✅ Hash/Salt : si vides -> on garde l’existant
            $newHash = trim($_POST['hashmdp_utilisateur'] ?? '');
            $newSalt = trim($_POST['selmdp_utilisateur'] ?? '');
            $hash = ($newHash !== '') ? $newHash : $user->getHashmdpUtilisateur();
            $salt = ($newSalt !== '') ? $newSalt : $user->getSelmdpUtilisateur();

            // Champ optionnel
            $telephone = (trim($_POST['telephone'] ?? '') !== '') ? trim($_POST['telephone']) : null;

            // ✅ On vérifie les champs vraiment obligatoires
            if ($nom === '' || $prenom === '' || $adresse === '' || $cp === '' || $ville === '' || $email === '' || $motDePasse === '' || $hash === '' || $salt === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $user->setNomUtilisateur($nom);
            $user->setPrenomUtilisateur($prenom);
            $user->setAdresseUtilisateur($adresse);
            $user->setCpUtilisateur($cp);
            $user->setVilleUtilisateur($ville);
            $user->setEmailUtilisateur($email);
            $user->setMdpUtilisateur($motDePasse);
            $user->setHashmdpUtilisateur($hash);
            $user->setSelmdpUtilisateur($salt);
            $user->setTelephoneUtilisateur($telephone);

            $this->model->update($user);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Utilisateur/Form_User_Modifier.php';
    }

    // ======================================================
    // SUPPRIMER
    // ======================================================
    public function supprimerUser(): void {
        $idUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;
        if ($idUtilisateur <= 0) die('ID utilisateur invalide.');

        // Pour afficher le formulaire de confirmation, on charge l'utilisateur
        $user = $this->model->getIdUtilisateur($idUtilisateur);
        if (!$user) die('Utilisateur introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idUtilisateur); // soft delete => actif=0 (selon ton modèle)
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Utilisateur/Form_User_Supprimer.php';
    }

    // ======================================================
    // REDIRECTION
    // ======================================================
    private function redirectToList(): void {
        // ✅ On aligne avec ton routeur (controller=utilisateur)
        header('Location: index.php?controller=utilisateur&action=liste');
        exit;
    }

    // ======================================================
    // CSRF
    // ======================================================
    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken = $_POST['csrf_token'] ?? '';

        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}

// ancien code 
/*require_once 'entities/Utilisateur.php';
require_once 'models/UtilisateurModel.php';

class UserControllers {
    private UtilisateurModel $model;

    public function __construct(PDO $connexion)
    {
        $this->model = new UtilisateurModel($connexion); // ✅ ON PASSE LA PDO
    }
    // Alias routeur
    public function liste(): void { $this->lister(); }
    public function lister(): void {
        // Optionnel : filtrer par idUsager (debug / accès direct)
        $idUser = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;

        if ($idUser > 0) {
            $u = $this->model->getIdUtilisateur($idUser);
            $user = $u ? [$u] : [];
        } else {
            // ton modèle filtre déjà actif=1
            $utilisateurs = $this->model->findAll(); // le model renvoie une liste
        }

        require 'Formulaires (vues)/Utilisateur/Liste_User.php';
    }

    // Aliases pour matcher le routeur (index.php)
    public function ajoutUtilisateur(): void { $this->ajoutUser(); }
    public function modifierUtilisateur(): void { $this->modifierUser(); }
    public function supprimerUtilisateur(): void { $this->supprimerUser(); }

    public function ajoutUser(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            // Champs obligatoires BDD (NOT NULL)
            $nom   = trim($_POST['nom_utilisateur'] ?? '');
            $prenom= trim($_POST['prenom_utilisateur'] ?? '');
            $adresse   = trim($_POST['adresse_utilisateur'] ?? '');
            $cp    = trim($_POST['cp_utilisateur'] ?? '');
            $ville = trim($_POST['ville_utilisateur'] ?? '');
            $email = trim($_POST['email_utilisateur'] ?? '');

            $motDePasse = trim($_POST['mdp_utilisateur'] ?? '');
            $hash       = trim($_POST['hashmdp_utilisateur'] ?? '');
            $salt           = trim($_POST['selmdp_utilisateur'] ?? '');

            // Champs optionnels (NULL autorisé)
            $telephone         = (trim($_POST['telephone'] ?? '') !== '') ? trim($_POST['telephone']) : null;

            if ($nom === '' || $prenom === '' || $adresse === '' || $cp === '' || $ville === '' || $email === '' || $motDePasse === '' || $hash === '' || $salt === '' || $telephone === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }
            $user = new Utilisateur($nom, $prenom, $adresse, $cp, $ville, $email, $motDePasse, $hash, $salt, $telephone);

            $this->model->insert($user);
            $this->redirectToList();
        }
        require 'Formulaires (vues)/Utilisateur/Form_User_Ajout.php';
    }

    public function modifierUser(): void {
        $idUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;
        if ($idUtilisateur <= 0) die('ID utilisateur invalide.');

        $user = $this->model->getIdUtilisateur($idUtilisateur);
        if (!$user) die('Utilisateur introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nom   = trim($_POST['nom_utilisateur'] ?? '');
            $prenom= trim($_POST['prenom_utilisateur'] ?? '');
            $adresse   = trim($_POST['adresse_utilisateur'] ?? '');
            $cp    = trim($_POST['cp_utilisateur'] ?? '');
            $ville = trim($_POST['ville_utilisateur'] ?? '');
            $email = trim($_POST['email_utilisateur'] ?? '');

            // Si vide => on garde l’existant (évite de casser le compte)
            $newHash = trim($_POST['hashmdp_utilisateur'] ?? '');
            $newSalt = trim($_POST['selmdp_utilisateur'] ?? '');
            $hash = ($newHash !== '') ? $newHash : $user->getHashmdpUtilisateur();
            $salt = ($newSalt !== '') ? $newSalt : $user->getSelmdpUtilisateur();

            $telephone         = (trim($_POST['telephone'] ?? '') !== '') ? trim($_POST['telephone']) : null;

            if ($nom === '' || $prenom === '' || $adresse === '' || $cp === '' || $ville === '' || $email === '' || $motDePasse === '' || $hash === '' || $salt === '' || $telephone === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $user->setNomUtilisateur($nom);
            $user->setPrenomUtilisateur($prenom);
            $user->setAdresseUtilisateur($adresse);
            $user->setCpUtilisateur($cp);
            $user->setVilleUtilisateur($ville);
            $user->setEmailUtilisateur($email);
            $user->setMdpUtilisateur($motDePasse);
            $user->setHashmdpUtilisateur($hash);
            $user->setSelmdpUtilisateur($salt);
            $user->setTelephoneUtilisateur($telephone);

            $this->model->update($user);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Utilisateur/Form_User_Modifier.php';
    }

    public function supprimerUser(): void {
        $idUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 0;
        if ($idUtilisateur <= 0) die('ID user invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idUtilisateur); // soft delete => actif=0
            $this->redirectToList();
        }

        $user = $this->model->getNomUtilisateur($idUsager);
        require 'Formulaires (vues)/Utilisateur/Form_User_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=usager&action=liste');
        exit;
    }

    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken = $_POST['csrf_token'] ?? '';

        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}*/