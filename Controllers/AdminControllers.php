<?php
require_once 'entities/Admin.php';
require_once 'models/AdminModel.php';

class AdminControllers {

    private AdminModel $model;

    public function __construct(PDO $connexion)
    {
    $this->model = new AdminModel($connexion);
    }

    public function liste(): void { $this->lister(); }

    public function lister(): void {
        $idAdmin = isset($_GET['idAdmin']) ? (int)$_GET['idAdmin'] : 0;

        if ($idAdmin > 0) {
            $a = $this->model->getIdAdmin($idAdmin);
            $admins = $a ? [$a] : [];
        } else {
            $admins = $this->model->findAll();
        }

        require 'Formulaires (vues)/Admin/Liste_Admin.php';
    }

    public function ajoutAdmin(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $pseudo = trim($_POST['pseudo'] ?? '');
            $mdpAdmin = trim($_POST['mdpAdmin'] ?? '');
            $hashAdmin = trim($_POST['hashAdmin'] ?? '');
            $selAdmin  = trim($_POST['selAdmin'] ?? '');

            if ($pseudo === '' || $mdpAdmin === '' || $hashAdmin === '' || $selAdmin === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $admin = new Admin(null, $pseudo, $mdpAdmin, $hashAdmin, $selAdmin);
            $this->model->create($admin);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Admin/Form_Admin_Ajout.php';
    }

    public function modifierAdmin(): void {
        $idAdmin = isset($_GET['idAdmin']) ? (int)$_GET['idAdmin'] : 0;
        if ($idAdmin <= 0) die('ID admin invalide.');

        $admin = $this->model->getIdAdmin($idAdmin);
        if (!$admin) die('Admin introuvable.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();

            $pseudo = trim($_POST['pseudo'] ?? '');
            $mdpAdmin = trim($_POST['mdpAdmin'] ?? '');
            $hashAdmin = trim($_POST['hashAdmin'] ?? '');
            $selAdmin  = trim($_POST['selAdmin'] ?? '');

            if ($pseudo === '' || $mdpAdmin === '' || $hashAdmin === '' || $selAdmin === '') {
                die('Tous les champs obligatoires doivent être renseignés.');
            }

            $admin->setPseudo($pseudo);
            $admin->setMdpAdmin($mdpAdmin);
            $admin->setHashAdmin($hashAdmin);
            $admin->setSelAdmin($selAdmin);

            $this->model->update($admin);
            $this->redirectToList();
        }

        require 'Formulaires (vues)/Admin/Fort_Admin_Modifier.php';
    }

    public function supprimerAdmin(): void {
        $idAdmin = isset($_GET['idAdmin']) ? (int)$_GET['idAdmin'] : 0;
        if ($idAdmin <= 0) die('ID admin invalide.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkTokenOrDie();
            $this->model->delete($idAdmin);
            $this->redirectToList();
        }

        $admin = $this->model->getIdAdmin($idAdmin);
        require 'Formulaires (vues)/Admin/Form_Admin_Supprimer.php';
    }

    /*private function redirectToList(): void {
        header('Location: index.php?controller=admin&action=liste');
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
