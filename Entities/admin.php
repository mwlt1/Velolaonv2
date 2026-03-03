<?php

class Admin
{
    private $idAdmin;
    private $pseudo;
    private $mdpAdmin;
    private $hashAdmin;
    private $selAdmin;

    public function __construct(
        $idAdmin = null,
        $pseudo = null,
        $mdpAdmin = null,
        $hashAdmin = null,
        $selAdmin = null
    ) {
        $this->idAdmin   = $idAdmin;
        $this->pseudo    = $pseudo;
        $this->mdpAdmin  = $mdpAdmin;
        $this->hashAdmin = $hashAdmin;
        $this->selAdmin  = $selAdmin;
    }

    public function getIdAdmin() { return $this->idAdmin; }
    public function setIdAdmin($idAdmin) { $this->idAdmin = $idAdmin; }

    public function getPseudo() { return $this->pseudo; }
    public function setPseudo($pseudo) { $this->pseudo = $pseudo; }

    public function getMdpAdmin() { return $this->mdpAdmin; }
    public function setMdpAdmin($mdpAdmin) { $this->mdpAdmin = $mdpAdmin; }

    public function getHashAdmin() { return $this->hashAdmin; }
    public function setHashAdmin($hashAdmin) { $this->hashAdmin = $hashAdmin; }

    public function getSelAdmin() { return $this->selAdmin; }
    public function setSelAdmin($selAdmin) { $this->selAdmin = $selAdmin; }
}
