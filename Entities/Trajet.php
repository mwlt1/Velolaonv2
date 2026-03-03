<?php

class Trajet
{
    private $idTrajet;
    private $dateHeureDebut;
    private $dateHeureFin;
    private $coutTrajet;

    public function __construct(
        $idTrajet = null,
        $dateHeureDebut = null,
        $dateHeureFin = null,
        $coutTrajet = null
    ) {
        $this->idTrajet       = $idTrajet;
        $this->dateHeureDebut = $dateHeureDebut;
        $this->dateHeureFin   = $dateHeureFin;
        $this->coutTrajet     = $coutTrajet;
    }

    public function getIdTrajet() { return $this->idTrajet; }
    public function setIdTrajet($idTrajet) { $this->idTrajet = $idTrajet; }

    public function getDateHeureDebut() { return $this->dateHeureDebut; }
    public function setDateHeureDebut($dateHeureDebut) { $this->dateHeureDebut = $dateHeureDebut; }

    public function getDateHeureFin() { return $this->dateHeureFin; }
    public function setDateHeureFin($dateHeureFin) { $this->dateHeureFin = $dateHeureFin; }

    public function getCoutTrajet() { return $this->coutTrajet; }
    public function setCoutTrajet($coutTrajet) { $this->coutTrajet = $coutTrajet; }
}
