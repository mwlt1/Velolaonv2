<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class LogUModel
{
    private $connexion;

    public function __construct() {
        $this->connexion = Database::getConnection();
    }

    //CRUD
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO logutilisateur (DateHeureLogU, adresseIPLogU, succesLogU, idUtilisateur)
                VALUES (:dh, :ip, :succ, :idU)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dh', $this->DateHeureLogU);
        $stmt->bindValue(':ip', $this->adresseIPLogU);
        $stmt->bindValue(':succ', $this->succesLogU, PDO::PARAM_INT);
        $stmt->bindValue(':idU', $this->idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $this->idLog = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?LogUtilisateur
    {
        $sql = "SELECT * FROM logutilisateur WHERE idLog = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new LogUtilisateur(
            $row['idLog'],
            $row['DateHeureLogU'],
            $row['adresseIPLogU'],
            $row['succesLogU'],
            $row['idUtilisateur']
        );
    }

    //READ all
    // findall = getall
    public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM logutilisateur");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new LogUtilisateur(
                $row['idLog'],
                $row['DateHeureLogU'],
                $row['adresseIPLogU'],
                $row['succesLogU'],
                $row['idUtilisateur']
            );
        }
        return $list;
    }

    //UPDATE
    public function update(): void
    {
        if ($this->idLog === null) return;
        $sql = "UPDATE logutilisateur
                SET DateHeureLogU = :dh,
                    adresseIPLogU = :ip,
                    succesLogU = :succ,
                    idUtilisateur = :idU
                WHERE idLog = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dh', $this->DateHeureLogU);
        $stmt->bindValue(':ip', $this->adresseIPLogU);
        $stmt->bindValue(':succ', $this->succesLogU, PDO::PARAM_INT);
        $stmt->bindValue(':idU', $this->idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->idLog, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
   public function delete($id) {
        $sql = "DELETE FROM logutilisateur WHERE idLog = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM logutilisateur WHERE idLog = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
