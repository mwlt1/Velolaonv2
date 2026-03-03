<?php
require_once 'entities/logAdmin.php';
require_once 'models/LogAModel.php';

class LAControllers {

    private LogAModel $model;

    public function __construct() {
        $this->model = new LogAModel();
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idLogAdmin = isset($_GET['idLogAdmin']) ? (int)$_GET['idLogAdmin'] : 0;

        if ($idLogAdmin > 0) {
            $l = $this->model->getIdLogAdmin($idLogAdmin);
            $logadmins = $l ? [$l] : [];
        } else {
            $logadmins = $this->model->findAll();
        }

        require 'Formulaires (vues)/LogAdmin/Liste_LA.php';
    }

    public function ajoutLogAdmin(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $date = trim($_POST['DateHeureLogA'] ?? '');
            $ip   = trim($_POST['adresseIPLogA'] ?? '');
            $req  = isset($_POST['requeteEnvoye']) ? (int)$_POST['requeteEnvoye'] : 0;
            $action = trim($_POST['action'] ?? '');
            $idAdmin = isset($_POST['idAdmin']) ? (int)$_POST['idAdmin'] : 0;

            if ($date === '' || $ip === '' || $action === '' || $idAdmin <= 0) {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $logadmin = new LogAdmin(null, $date, $ip, $req, $action, $idAdmin);
            $this->model->create($logadmin);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/LogAdmin/Form_LA_Ajout.php';
    }

    public function modifierLogAdmin(): void {
        $idLogAdmin = isset($_GET['idLogAdmin']) ? (int)$_GET['idLogAdmin'] : 0;
        if ($idLogAdmin <= 0) die('ID log admin invalide.');

        $logadmin = $this->model->getIdLogAdmin($idLogAdmin);
        if (!$logadmin) die('Log admin introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $date = trim($_POST['DateHeureLogA'] ?? '');
            $ip   = trim($_POST['adresseIPLogA'] ?? '');
            $req  = isset($_POST['requeteEnvoye']) ? (int)$_POST['requeteEnvoye'] : 0;
            $action = trim($_POST['action'] ?? '');
            $idAdmin = isset($_POST['idAdmin']) ? (int)$_POST['idAdmin'] : 0;

            if ($date === '' || $ip === '' || $action === '' || $idAdmin <= 0) {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $logadmin->setDateHeureLogA($date);
            $logadmin->setAdresseIPLogA($ip);
            $logadmin->setRequeteEnvoye($req);
            $logadmin->setAction($action);
            $logadmin->setIdAdmin($idAdmin);

            $this->model->update($logadmin);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/LogAdmin/Form_LA_Modifier.php';
    }

    public function supprimerLogAdmin(): void {
        $idLogAdmin = isset($_GET['idLogAdmin']) ? (int)$_GET['idLogAdmin'] : 0;
        if ($idLogAdmin <= 0) die('ID log admin invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idLogAdmin);
            $this->redirectToList();
        }

        $logadmin = $this->model->getIdLogAdmin($idLogAdmin);
        require 'Formulaires (vues)/LogAdmin/Form_LA_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=logadmin&action=liste');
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
