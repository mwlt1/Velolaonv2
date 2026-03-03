<?php
require_once 'entities/Abonnement.php';
require_once 'models/AbonnementModel.php';

class AboControllers {

    private AbonnementModel $model;

    public function __construct(PDO $connexion) {
    $this->model = new AbonnementModel($connexion);
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idAbo = isset($_GET['idAbo']) ? (int)$_GET['idAbo'] : 0;

        if ($idAbo > 0) {
            $a = $this->model->getIdAbo($idAbo);
            $abonnements = $a ? [$a] : [];
        } else {
            $abonnements = $this->model->findAll();
        }

        require 'Formulaires (vues)/Abonnement/Liste_Abo.php';
    }

    public function ajoutAbonnement(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nomAbo = trim($_POST['nomAbo'] ?? '');
            $Datedebut = trim($_POST['Datedebut'] ?? '');
            $Datefin = trim($_POST['Datefin'] ?? '');
            $tarifminutes = $_POST['tarifminutes'] ?? '';
            $tarifAbo = $_POST['tarifAbo'] ?? '';
            $tempsfree = $_POST['tempsfree'] ?? '';

            if ($nomAbo === '' || $Datedebut === '' || $Datefin === '' || $tarifminutes === '' || $tarifAbo === '' || $tempsfree === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $abonnement = new Abonnement(
                null,
                $nomAbo,
                $Datedebut,
                $Datefin,
                (int)$tarifminutes,
                (int)$tarifAbo,
                (int)$tempsfree
            );

            $this->model->create($abonnement);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Abonnement/Form_Abo_Ajout.php';
    }

    public function modifierAbonnement(): void {
        $idAbo = isset($_GET['idAbo']) ? (int)$_GET['idAbo'] : 0;
        if ($idAbo <= 0) die('ID abonnement invalide.');

        $abonnement = $this->model->getIdAbo($idAbo);
        if (!$abonnement) die('Abonnement introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nomAbo = trim($_POST['nomAbo'] ?? '');
            $Datedebut = trim($_POST['Datedebut'] ?? '');
            $Datefin = trim($_POST['Datefin'] ?? '');
            $tarifminutes = $_POST['tarifminutes'] ?? '';
            $tarifAbo = $_POST['tarifAbo'] ?? '';
            $tempsfree = $_POST['tempsfree'] ?? '';

            if ($nomAbo === '' || $Datedebut === '' || $Datefin === '' || $tarifminutes === '' || $tarifAbo === '' || $tempsfree === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $abonnement->setNomAbo($nomAbo);
            $abonnement->setDatedebut($Datedebut);
            $abonnement->setDatefin($Datefin);
            $abonnement->setTarifminutes((int)$tarifminutes);
            $abonnement->setTarifAbo((int)$tarifAbo);
            $abonnement->setTempsfree((int)$tempsfree);

            $this->model->update($abonnement);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Abonnement/Form_Abo_Modifier.php';
    }

    public function supprimerAbonnement(): void {
        $idAbo = isset($_GET['idAbo']) ? (int)$_GET['idAbo'] : 0;
        if ($idAbo <= 0) die('ID abonnement invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idAbo);
            $this->redirectToList();
        }

        $abonnement = $this->model->findById($idAbo);
        require 'views/abonnement/supprimer.php';
    }

    private function redirectToList(): void {
        header('Location: index.php?controller=abonnement&action=liste');
        exit;
    }

    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken    = $_POST['csrf_token'] ?? '';
        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}
