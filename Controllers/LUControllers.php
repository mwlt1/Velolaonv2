<?php
require_once 'entities/logUtilisateur.php';
require_once 'models/LogUModel.php';

class LUControllers {

    private LogUModel $model;

    public function __construct() {
        $this->model = new LogUModel();
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idLog = isset($_GET['idLog']) ? (int)$_GET['idLog'] : 0;

        if ($idLog > 0) {
            $l = $this->model->getIdLog($idLog);
            $logutilisateurs = $l ? [$l] : [];
        } else {
            $logutilisateurs = $this->model->findAll();
        }

        require 'Formulaires (vues)/LogUtilisateur/Liste_LU.php';
    }

    public function ajoutLogUtilisateur(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $date = trim($_POST['DateHeureLogU'] ?? '');
            $ip   = trim($_POST['adresseIPLogU'] ?? '');
            $ok   = isset($_POST['succesLogU']) ? (int)$_POST['succesLogU'] : 0;
            $idUtilisateur = isset($_POST['idUtilisateur']) ? (int)$_POST['idUtilisateur'] : 0;

            if ($date === '' || $ip === '' || $idUtilisateur <= 0) {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $logu = new logUtilisateur(null, $date, $ip, $ok, $idUtilisateur);
            $this->model->create($logu);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/LogUtilisateur/Form_LU_Ajout.php';
    }

    public function modifierLogUtilisateur(): void {
        $idLog = isset($_GET['idLog']) ? (int)$_GET['idLog'] : 0;
        if ($idLog <= 0) die('ID log utilisateur invalide.');

        $logu = $this->model->getIdLog($idLog);
        if (!$logu) die('Log utilisateur introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $date = trim($_POST['DateHeureLogU'] ?? '');
            $ip   = trim($_POST['adresseIPLogU'] ?? '');
            $ok   = isset($_POST['succesLogU']) ? (int)$_POST['succesLogU'] : 0;
            $idUtilisateur = isset($_POST['idUtilisateur']) ? (int)$_POST['idUtilisateur'] : 0;

            if ($date === '' || $ip === '' || $idUtilisateur <= 0) {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $logu->setDateHeureLogU($date);
            $logu->setAdresseIPLogU($ip);
            $logu->setSuccesLogU($ok);
            $logu->setIdUtilisateur($idUtilisateur);

            $this->model->update($logu);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/LogUtilisateur/Form_LU_Modifier.php';
    }

    public function supprimerLogUtilisateur(): void {
        $idLog = isset($_GET['idLog']) ? (int)$_GET['idLog'] : 0;
        if ($idLog <= 0) die('ID log utilisateur invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idLog);
            $this->redirectToList();
        }

        $logu = $this->model->getIdLog($idLog);
        require 'Formulaires (vues)/LogUtilisateur/Form_LU_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=logutilisateur&action=liste');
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
