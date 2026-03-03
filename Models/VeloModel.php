<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class VeloModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion) {
        $this->connexion = $connexion;
    }

    public function findAll() {
        $sql = "SELECT * FROM velo";
        $stmt = $this->connexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    //CRUD
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO velo (etatVelo, dateMiseEnService)
                VALUES (:etat, :dateMS)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':etat', $this->etatVelo);
        $stmt->bindValue(':dateMS', $this->dateMiseEnService);
        $stmt->execute();
        $this->idVelo = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?Velo
    {
        $sql = "SELECT * FROM velo WHERE idVelo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Velo(
            $row['idVelo'],
            $row['etatVelo'],
            $row['dateMiseEnService']
        );
    }

    //READ all
    // findall = getall
    /*public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM velo");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Velo(
                $row['idVelo'],
                $row['etatVelo'],
                $row['dateMiseEnService']
            );
        }
        return $list;
    }*/

    //UPDATE
    public function update(): void
    {
        if ($this->idVelo === null) return;
        $sql = "UPDATE velo
                SET etatVelo = :etat,
                    dateMiseEnService = :dateMS
                WHERE idVelo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':etat', $this->etatVelo);
        $stmt->bindValue(':dateMS', $this->dateMiseEnService);
        $stmt->bindValue(':id', $this->idVelo, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
    public function delete($id) {
        $sql = "DELETE FROM velo WHERE idVelo = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*// supprimer directement sans créer d'objet.
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM velo WHERE idVelo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
