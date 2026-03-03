<?php
require_once 'entities/Station.php';
require_once 'models/StationModel.php';

class StationControllers {
    private StationModel $model;

    public function __construct(PDO $connexion) {
    $this->model = new StationModel($connexion);
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idStation = isset($_GET['idStation']) ? (int)$_GET['idStation'] : 0;

        if ($idStation > 0) {
            $s = $this->model->getIdStation($idStation);
            $stations = $s ? [$s] : [];
        } else {
            $stations = $this->model->findAll();
        }

        require 'Formulaires (vues)/Station/Liste_Station.php';
    }

    public function ajoutStation(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nom = trim($_POST['nomStation'] ?? '');
            $lat = $_POST['coordoGPSLatitude'] ?? '';
            $lng = $_POST['coordoGPSLongitude'] ?? '';
            $nb  = $_POST['nbEmplacementsTotal'] ?? '';

            if ($nom === '' || $lat === '' || $lng === '' || $nb === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $station = new Station(null, $nom, (float)$lat, (float)$lng, (int)$nb);
            $this->model->insert($station);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Station/Form_Station_Ajout.php';
    }

    public function modifierStation(): void {
        $idStation = isset($_GET['idStation']) ? (int)$_GET['idStation'] : 0;
        if ($idStation <= 0) die('ID station invalide.');

        $station = $this->model->getIdStation($idStation);
        if (!$station) die('Station introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $nom = trim($_POST['nomStation'] ?? '');
            $lat = $_POST['coordoGPSLatitude'] ?? '';
            $lng = $_POST['coordoGPSLongitude'] ?? '';
            $nb  = $_POST['nbEmplacementsTotal'] ?? '';

            if ($nom === '' || $lat === '' || $lng === '' || $nb === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $station->setNomStation($nom);
            $station->setCoordoGPSLatitude((float)$lat);
            $station->setCoordoGPSLongitude((float)$lng);
            $station->setNbEmplacementsTotal((int)$nb);

            $this->model->update($station);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Station/Form_Station_Modifier.php';
    }

    public function supprimerStation(): void {
        $idStation = isset($_GET['idStation']) ? (int)$_GET['idStation'] : 0;
        if ($idStation <= 0) die('ID station invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idStation);
            $this->redirectToList();
        }

        $station = $this->model->getIdStation($idStation);
        require 'Formulaires (vues)/Station/Form_Station_supprimer.php';
    }

    private function redirectToList(): void {
    header('Location: index.php?controller=station&action=liste');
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
}
