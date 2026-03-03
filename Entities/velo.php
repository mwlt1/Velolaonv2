<?php

class Velo
{
    private $idVelo;
    private $etatVelo;
    private $dateMiseEnService;

    public function __construct(
        $idVelo = null,
        $etatVelo = null,
        $dateMiseEnService = null
    ) {
        $this->idVelo           = $idVelo;
        $this->etatVelo         = $etatVelo;
        $this->dateMiseEnService = $dateMiseEnService;
    }

    public function getIdVelo() { return $this->idVelo; }
    public function setIdVelo($idVelo) { $this->idVelo = $idVelo; }

    public function getEtatVelo() { return $this->etatVelo; }
    public function setEtatVelo($etatVelo) { $this->etatVelo = $etatVelo; }

    public function getDateMiseEnService() { return $this->dateMiseEnService; }
    public function setDateMiseEnService($dateMiseEnService) { $this->dateMiseEnService = $dateMiseEnService; }
}
