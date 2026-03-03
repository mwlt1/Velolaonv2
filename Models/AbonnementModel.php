<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class AbonnementModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM abonnement ORDER BY idAbo DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // ou objets si tu veux
    }

    //CRUD
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO abonnement (nomAbo, Datedebut, Datefin, tarifminutes, tarifAbo, tempsfree)
                VALUES (:nom, :dd, :df, :tm, :ta, :tf)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $this->nomAbo);
        $stmt->bindValue(':dd', $this->Datedebut);
        $stmt->bindValue(':df', $this->Datefin);
        $stmt->bindValue(':tm', $this->tarifminutes, PDO::PARAM_INT);
        $stmt->bindValue(':ta', $this->tarifAbo, PDO::PARAM_INT);
        $stmt->bindValue(':tf', $this->tempsfree, PDO::PARAM_INT);
        $stmt->execute();
        $this->idAbo = $connexion->lastInsertId();
    }

    //READ one
    // ? = if abrégé
    public static function findById(int $id): ?Abonnement
    {
        $sql = "SELECT * FROM abonnement WHERE idAbo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Abonnement(
            $row['idAbo'],
            $row['nomAbo'],
            $row['Datedebut'],
            $row['Datefin'],
            $row['tarifminutes'],
            $row['tarifAbo'],
            $row['tempsfree']
        );
    }

    //READ all
    // findall = getall
    /*public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM abonnement");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Abonnement(
                $row['idAbo'],
                $row['nomAbo'],
                $row['Datedebut'],
                $row['Datefin'],
                $row['tarifminutes'],
                $row['tarifAbo'],
                $row['tempsfree']
            );
        }
        return $list;
    }*/

    //UPDATE
    public function update(): void
    {
        if ($this->idAbo === null) return;
        $sql = "UPDATE abonnement
                SET nomAbo = :nom,
                    Datedebut = :dd,
                    Datefin = :df,
                    tarifminutes = :tm,
                    tarifAbo = :ta,
                    tempsfree = :tf
                WHERE idAbo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $this->nomAbo);
        $stmt->bindValue(':dd', $this->Datedebut);
        $stmt->bindValue(':df', $this->Datefin);
        $stmt->bindValue(':tm', $this->tarifminutes, PDO::PARAM_INT);
        $stmt->bindValue(':ta', $this->tarifAbo, PDO::PARAM_INT);
        $stmt->bindValue(':tf', $this->tempsfree, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->idAbo, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
    public function delete($id) {
        $sql = "DELETE FROM abonnement WHERE idAbo = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM abonnement WHERE idAbo = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
