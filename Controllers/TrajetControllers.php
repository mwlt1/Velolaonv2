<?php
require_once 'entities/Trajet.php';
require_once 'models/TrajetModel.php';

class TrajetControllers {

    private TrajetModel $model;

    public function __construct(PDO $connexion) {
    $this->model = new TrajetModel($connexion);
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idTrajet = isset($_GET['idTrajet']) ? (int)$_GET['idTrajet'] : 0;

        if ($idTrajet > 0) {
            $t = $this->model->getIdTrajet($idTrajet);
            $trajets = $t ? [$t] : [];
        } else {
            $trajets = $this->model->findAll();
        }

        require 'Formulaires (vues)/Trajet/Liste_Trajet.php';
    }

    public function ajoutTrajet(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $debut = trim($_POST['dateHeureDebut'] ?? '');
            $fin   = trim($_POST['dateHeureFin'] ?? '');
            $cout  = $_POST['coutTrajet'] ?? '';

            if ($debut === '' || $fin === '' || $cout === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $trajet = new Trajet(null, $debut, $fin, $cout);
            $this->model->create($trajet);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Trajet/Form_Trajet_Ajout.php';
    }

    public function modifierTrajet(): void {
        $idTrajet = isset($_GET['idTrajet']) ? (int)$_GET['idTrajet'] : 0;
        if ($idTrajet <= 0) die('ID trajet invalide.');

        $trajet = $this->model->getIdTrajet($idTrajet);
        if (!$trajet) die('Trajet introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $debut = trim($_POST['dateHeureDebut'] ?? '');
            $fin   = trim($_POST['dateHeureFin'] ?? '');
            $cout  = $_POST['coutTrajet'] ?? '';

            if ($debut === '' || $fin === '' || $cout === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $trajet->setDateHeureDebut($debut);
            $trajet->setDateHeureFin($fin);
            $trajet->setCoutTrajet($cout);

            $this->model->update($trajet);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Trajet/Form_Trajet_Modifier.php';
    }

    public function supprimerTrajet(): void {
        $idTrajet = isset($_GET['idTrajet']) ? (int)$_GET['idTrajet'] : 0;
        if ($idTrajet <= 0) die('ID trajet invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idTrajet);
            $this->redirectToList();
        }

        $trajet = $this->model->getIdTrajet($idTrajet);
        require 'Formulaires (vues)/Trajet/Form_Trajet_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=trajet&action=liste');
        exit;
    }*/

    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken    = $_POST['csrf_token'] ?? '';
        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}
