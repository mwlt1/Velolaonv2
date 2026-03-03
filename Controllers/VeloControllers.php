<?php
require_once 'entities/Velo.php';
require_once 'models/VeloModel.php';

class VeloControllers { 
    private $model;

    public function __construct(PDO $connexion) {
        $this->model = new VeloModel($connexion);
    }

    public function liste(): void { $this->lister(); }


    public function lister(): void {
        $idVelo = isset($_GET['idVelo']) ? (int)$_GET['idVelo'] : 0;

        if ($idVelo > 0) {
            $v = $this->model->getIdVelo($idVelo);
            $velos = $v ? [$v] : [];
        } else {
            $velos = $this->model->findAll();
        }

        require 'Formulaires (vues)/Velo/Liste_Velo.php';
    }

    public function ajoutVelo(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $etat = trim($_POST['etatVelo'] ?? '');
            $date = trim($_POST['dateMiseEnService'] ?? '');

            if ($etat === '' || $date === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $velo = new Velo(null, $etat, $date);
            $this->model->insert($velo);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Velo/Form_Velo_Ajout.php';
    }

    public function modifierVelo(): void {
        $idVelo = isset($_GET['idVelo']) ? (int)$_GET['idVelo'] : 0;
        if ($idVelo <= 0) die('ID vélo invalide.');

        $velo = $this->model->getIdVelo($idVelo);
        if (!$velo) die('Vélo introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $etat = trim($_POST['etatVelo'] ?? '');
            $date = trim($_POST['dateMiseEnService'] ?? '');

            if ($etat === '' || $date === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $velo->setEtatVelo($etat);
            $velo->setDateMiseEnService($date);

            $this->model->update($velo);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Velo/Form_Velo_Modifier.php';
    }

    public function supprimerVelo(): void {
        $idVelo = isset($_GET['idVelo']) ? (int)$_GET['idVelo'] : 0;
        if ($idVelo <= 0) die('ID vélo invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idVelo);
            $this->redirectToList();
        }

        $velo = $this->model->getIdVelo($idVelo);
        require 'Formulaires (vues)/Velo/Form_Velo_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=velo&action=liste');
        exit;
    }*/

    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken = $_POST['csrf_token'] ?? '';
        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}
