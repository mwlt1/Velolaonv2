<?php

class Habilitation
{
    private $idHabilitation;
    private $role;
    private $niveauHabilitation;

    public function __construct(
        $idHabilitation = null,
        $role = null,
        $niveauHabilitation = null
    ) {
        $this->idHabilitation    = $idHabilitation;
        $this->role              = $role;
        $this->niveauHabilitation = $niveauHabilitation;
    }

    public function getIdHabilitation() { return $this->idHabilitation; }
    public function setIdHabilitation($idHabilitation) { $this->idHabilitation = $idHabilitation; }

    public function getRole() { return $this->role; }
    public function setRole($role) { $this->role = $role; }

    public function getNiveauHabilitation() { return $this->niveauHabilitation; }
    public function setNiveauHabilitation($niveauHabilitation) { $this->niveauHabilitation = $niveauHabilitation; }
}
