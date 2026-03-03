<?php
require_once 'entities/Habilitation.php';
require_once 'models/HabilitationModel.php';

class HabControllers {

    private HabilitationModel $model;

    public function __construct() {
        $this->model = new HabilitationModel();
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idHabilitation = isset($_GET['idHabilitation']) ? (int)$_GET['idHabilitation'] : 0;

        if ($idHabilitation > 0) {
            $h = $this->model->getIdHabilitation($idHabilitation);
            $habilitations = $h ? [$h] : [];
        } else {
            $habilitations = $this->model->findAll();
        }

        require 'Formulaires (vues)/Habilitation/Liste_Hab.php';
    }

    public function ajoutHabilitation(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $role  = trim($_POST['role'] ?? '');
            $niveau= $_POST['niveauHabilitation'] ?? '';

            if ($role === '' || $niveau === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $habilitation = new Habilitation(null, $role, (int)$niveau);
            $this->model->create($habilitation);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Habilitation/Form_Hab_Ajout.php';
    }

    public function modifierHabilitation(): void {
        $idHabilitation = isset($_GET['idHabilitation']) ? (int)$_GET['idHabilitation'] : 0;
        if ($idHabilitation <= 0) die('ID habilitation invalide.');

        $habilitation = $this->model->getIdHabilitation($idHabilitation);
        if (!$habilitation) die('Habilitation introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $role  = trim($_POST['role'] ?? '');
            $niveau= $_POST['niveauHabilitation'] ?? '';

            if ($role === '' || $niveau === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $habilitation->setRole($role);
            $habilitation->setNiveauHabilitation((int)$niveau);

            $this->model->update($habilitation);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Habilitation/Form_Hab_Modifier.php';
    }

    public function supprimerHabilitation(): void {
        $idHabilitation = isset($_GET['idHabilitation']) ? (int)$_GET['idHabilitation'] : 0;
        if ($idHabilitation <= 0) die('ID habilitation invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idHabilitation);
            $this->redirectToList();
        }

        $habilitation = $this->model->getIdHabilitation($idHabilitation);
        require 'Formulaires (vues)/Habilitation/Form_Hab_Supprimer.php';
    }

    // private function redirectToList(): void {
    //     header('Location: index.php?controller=habilitation&action=liste');
    //     exit;
    // }

    private function checkTokenOrDie(): void {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken    = $_POST['csrf_token'] ?? '';
        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            die('Erreur de sécurité : Token CSRF invalide !');
        }
    }
}
