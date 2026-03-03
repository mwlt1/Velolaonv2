<?php

class LogUtilisateur
{
    private $idLog;
    private $DateHeureLogU;
    private $adresseIPLogU;
    private $succesLogU;
    private $idUtilisateur;

    public function __construct(
        $idLog = null,
        $DateHeureLogU = null,
        $adresseIPLogU = null,
        $succesLogU = null,
        $idUtilisateur = null
    ) {
        $this->idLog          = $idLog;
        $this->DateHeureLogU  = $DateHeureLogU;
        $this->adresseIPLogU  = $adresseIPLogU;
        $this->succesLogU     = $succesLogU;
        $this->idUtilisateur  = $idUtilisateur;
    }

    public function getIdLog() { return $this->idLog; }
    public function setIdLog($idLog) { $this->idLog = $idLog; }

    public function getDateHeureLogU() { return $this->DateHeureLogU; }
    public function setDateHeureLogU($DateHeureLogU) { $this->DateHeureLogU = $DateHeureLogU; }

    public function getAdresseIPLogU() { return $this->adresseIPLogU; }
    public function setAdresseIPLogU($adresseIPLogU) { $this->adresseIPLogU = $adresseIPLogU; }

    public function getSuccesLogU() { return $this->succesLogU; }
    public function setSuccesLogU($succesLogU) { $this->succesLogU = $succesLogU; }

    public function getIdUtilisateur() { return $this->idUtilisateur; }
    public function setIdUtilisateur($idUtilisateur) { $this->idUtilisateur = $idUtilisateur; }
}
