<?php

class Abonnement
{
    private $idAbo;
    private $nomAbo;
    private $Datedebut;
    private $Datefin;
    private $tarifminutes;
    private $tarifAbo;
    private $tempsfree;

    public function __construct(
        $idAbo = null,
        $nomAbo = null,
        $Datedebut = null,
        $Datefin = null,
        $tarifminutes = null,
        $tarifAbo = null,
        $tempsfree = null
    ) {
        $this->idAbo = $idAbo;
        $this->nomAbo = $nomAbo;
        $this->Datedebut = $Datedebut;
        $this->Datefin = $Datefin;
        $this->tarifminutes = $tarifminutes;
        $this->tarifAbo = $tarifAbo;
        $this->tempsfree = $tempsfree;
    }

    public function getIdAbo() { return $this->idAbo; }
    public function setIdAbo($idAbo) { $this->idAbo = $idAbo; }

    public function getNomAbo() { return $this->nomAbo; }
    public function setNomAbo($nomAbo) { $this->nomAbo = $nomAbo; }

    public function getDatedebut() { return $this->Datedebut; }
    public function setDatedebut($Datedebut) { $this->Datedebut = $Datedebut; }

    public function getDatefin() { return $this->Datefin; }
    public function setDatefin($Datefin) { $this->Datefin = $Datefin; }

    public function getTarifminutes() { return $this->tarifminutes; }
    public function setTarifminutes($tarifminutes) { $this->tarifminutes = $tarifminutes; }

    public function getTarifAbo() { return $this->tarifAbo; }
    public function setTarifAbo($tarifAbo) { $this->tarifAbo = $tarifAbo; }

    public function getTempsfree() { return $this->tempsfree; }
    public function setTempsfree($tempsfree) { $this->tempsfree = $tempsfree; }
}
