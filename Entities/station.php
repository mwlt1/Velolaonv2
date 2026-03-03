<?php

class Station
{
    private $idStation;
    private $nomStation;
    private $coordoGPSLatitude;
    private $coordoGPSLongitude;
    private $nbEmplacementsTotal;

    public function __construct(
        $idStation = null,
        $nomStation = null,
        $coordoGPSLatitude = null,
        $coordoGPSLongitude = null,
        $nbEmplacementsTotal = null
    ) {
        $this->idStation          = $idStation;
        $this->nomStation         = $nomStation;
        $this->coordoGPSLatitude  = $coordoGPSLatitude;
        $this->coordoGPSLongitude = $coordoGPSLongitude;
        $this->nbEmplacementsTotal = $nbEmplacementsTotal;
    }

    public function getIdStation() { return $this->idStation; }
    public function setIdStation($idStation) { $this->idStation = $idStation; }

    public function getNomStation() { return $this->nomStation; }
    public function setNomStation($nomStation) { $this->nomStation = $nomStation; }

    public function getCoordoGPSLatitude() { return $this->coordoGPSLatitude; }
    public function setCoordoGPSLatitude($coordoGPSLatitude) { $this->coordoGPSLatitude = $coordoGPSLatitude; }

    public function getCoordoGPSLongitude() { return $this->coordoGPSLongitude; }
    public function setCoordoGPSLongitude($coordoGPSLongitude) { $this->coordoGPSLongitude = $coordoGPSLongitude; }

    public function getNbEmplacementsTotal() { return $this->nbEmplacementsTotal; }
    public function setNbEmplacementsTotal($nbEmplacementsTotal) { $this->nbEmplacementsTotal = $nbEmplacementsTotal; }
}
