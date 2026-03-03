<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class TrajetModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM trajet ORDER BY idTrajet DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // ou objets Trajet si tu préfères
    }

    //CRUD
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO trajet (dateHeureDebut, dateHeureFin, coutTrajet)
                VALUES (:dd, :df, :cout)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dd', $this->dateHeureDebut);
        $stmt->bindValue(':df', $this->dateHeureFin);
        $stmt->bindValue(':cout', $this->coutTrajet);
        $stmt->execute();
        $this->idTrajet = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?Trajet
    {
        $sql = "SELECT * FROM trajet WHERE idTrajet = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Trajet(
            $row['idTrajet'],
            $row['dateHeureDebut'],
            $row['dateHeureFin'],
            $row['coutTrajet']
        );
    }

    //UPDATE
    public function update(): void
    {
        if ($this->idTrajet === null) return;
        $sql = "UPDATE trajet
                SET dateHeureDebut = :dd,
                    dateHeureFin = :df,
                    coutTrajet = :cout
                WHERE idTrajet = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dd', $this->dateHeureDebut);
        $stmt->bindValue(':df', $this->dateHeureFin);
        $stmt->bindValue(':cout', $this->coutTrajet);
        $stmt->bindValue(':id', $this->idTrajet, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
   public function delete($id) {
        $sql = "DELETE FROM trajet WHERE idTrajet = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM trajet WHERE idTrajet = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
