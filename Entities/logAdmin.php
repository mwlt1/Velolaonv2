<?php

class LogAdmin
{
    private $idLogAdmin;
    private $DateHeureLogA;
    private $adresseIPLogA;
    private $requeteEnvoye;
    private $action;
    private $idAdmin;

    public function __construct(
        $idLogAdmin = null,
        $DateHeureLogA = null,
        $adresseIPLogA = null,
        $requeteEnvoye = null,
        $action = null,
        $idAdmin = null
    ) {
        $this->idLogAdmin    = $idLogAdmin;
        $this->DateHeureLogA = $DateHeureLogA;
        $this->adresseIPLogA = $adresseIPLogA;
        $this->requeteEnvoye = $requeteEnvoye;
        $this->action        = $action;
        $this->idAdmin       = $idAdmin;
    }

    public function getIdLogAdmin() { return $this->idLogAdmin; }
    public function setIdLogAdmin($idLogAdmin) { $this->idLogAdmin = $idLogAdmin; }

    public function getDateHeureLogA() { return $this->DateHeureLogA; }
    public function setDateHeureLogA($DateHeureLogA) { $this->DateHeureLogA = $DateHeureLogA; }

    public function getAdresseIPLogA() { return $this->adresseIPLogA; }
    public function setAdresseIPLogA($adresseIPLogA) { $this->adresseIPLogA = $adresseIPLogA; }

    public function getRequeteEnvoye() { return $this->requeteEnvoye; }
    public function setRequeteEnvoye($requeteEnvoye) { $this->requeteEnvoye = $requeteEnvoye; }

    public function getAction() { return $this->action; }
    public function setAction($action) { $this->action = $action; }

    public function getIdAdmin() { return $this->idAdmin; }
    public function setIdAdmin($idAdmin) { $this->idAdmin = $idAdmin; }
}
