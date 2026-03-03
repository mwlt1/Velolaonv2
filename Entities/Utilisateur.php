<?php

class Utilisateur
{
    private $idUtilisateur;
    private $nom_utilisateur;
    private $prenom_utilisateur;
    private $email_utilisateur;
    private $telephone_utilisateur;
    private $adresse_utilisateur;
    private $cp_utilisateur;
    private $ville_utilisateur;
    private $mdp_utilisateur;
    private $hashmdp_utilisateur;
    private $selmdp_utilisateur;

    public function __construct(
        $idUtilisateur = null,
        $nom_utilisateur = null,
        $prenom_utilisateur = null,
        $email_utilisateur = null,
        $telephone_utilisateur = null,
        $adresse_utilisateur = null,
        $cp_utilisateur = null,
        $ville_utilisateur = null,
        $mdp_utilisateur = null,
        $hashmdp_utilisateur = null,
        $selmdp_utilisateur = null,
    ) {
        $this->idUtilisateur        = $idUtilisateur;
        $this->nom_utilisateur      = $nom_utilisateur;
        $this->prenom_utilisateur   = $prenom_utilisateur;
        $this->email_utilisateur    = $email_utilisateur;
        $this->telephone_utilisateur = $telephone_utilisateur;
        $this->adresse_utilisateur  = $adresse_utilisateur;
        $this->cp_utilisateur       = $cp_utilisateur;
        $this->ville_utilisateur    = $ville_utilisateur;
        $this->mdp_utilisateur      = $mdp_utilisateur;
        $this->hashmdp_utilisateur  = $hashmdp_utilisateur;
        $this->selmdp_utilisateur   = $selmdp_utilisateur;
    }

    public function getIdUtilisateur() { return $this->idUtilisateur; }
    public function setIdUtilisateur($idUtilisateur) { $this->idUtilisateur = $idUtilisateur; }

    public function getNomUtilisateur() { return $this->nom_utilisateur; }
    public function setNomUtilisateur($nom_utilisateur) { $this->nom_utilisateur = $nom_utilisateur; }

    public function getPrenomUtilisateur() { return $this->prenom_utilisateur; }
    public function setPrenomUtilisateur($prenom_utilisateur) { $this->prenom_utilisateur = $prenom_utilisateur; }

    public function getEmailUtilisateur() { return $this->email_utilisateur; }
    public function setEmailUtilisateur($email_utilisateur) { $this->email_utilisateur = $email_utilisateur; }

    public function getTelephoneUtilisateur() { return $this->telephone_utilisateur; }
    public function setTelephoneUtilisateur($telephone_utilisateur) { $this->telephone_utilisateur = $telephone_utilisateur; }

    public function getAdresseUtilisateur() { return $this->adresse_utilisateur; }
    public function setAdresseUtilisateur($adresse_utilisateur) { $this->adresse_utilisateur = $adresse_utilisateur; }

    public function getCpUtilisateur() { return $this->cp_utilisateur; }
    public function setCpUtilisateur($cp_utilisateur) { $this->cp_utilisateur = $cp_utilisateur; }

    public function getVilleUtilisateur() { return $this->ville_utilisateur; }
    public function setVilleUtilisateur($ville_utilisateur) { $this->ville_utilisateur = $ville_utilisateur; }

    public function getMdpUtilisateur() { return $this->mdp_utilisateur; }
    public function setMdpUtilisateur($mdp_utilisateur) { $this->mdp_utilisateur = $mdp_utilisateur; }

    public function getHashmdpUtilisateur() { return $this->hashmdp_utilisateur; }
    public function setHashmdpUtilisateur($hashmdp_utilisateur) { $this->hashmdp_utilisateur = $hashmdp_utilisateur; }

    public function getSelmdpUtilisateur() { return $this->selmdp_utilisateur; }
    public function setSelmdpUtilisateur($selmdp_utilisateur) { $this->selmdp_utilisateur = $selmdp_utilisateur; }

}
