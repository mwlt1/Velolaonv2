<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class LogAModel
{
    private $connexion;

    public function __construct() {
        $this->connexion = Database::getConnection();
    }

    //CRUD 
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO logadmin (DateHeureLogA, adresseIPLogA, requeteEnvoye, action, idAdmin)
                VALUES (:dh, :ip, :req, :action, :idAdmin)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dh', $this->DateHeureLogA);
        $stmt->bindValue(':ip', $this->adresseIPLogA);
        $stmt->bindValue(':req', $this->requeteEnvoye, PDO::PARAM_INT);
        $stmt->bindValue(':action', $this->action);
        $stmt->bindValue(':idAdmin', $this->idAdmin, PDO::PARAM_INT);
        $stmt->execute();
        $this->idLogAdmin = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?LogAdmin
    {
        $sql = "SELECT * FROM logadmin WHERE idLogAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new LogAdmin(
            $row['idLogAdmin'],
            $row['DateHeureLogA'],
            $row['adresseIPLogA'],
            $row['requeteEnvoye'],
            $row['action'],
            $row['idAdmin']
        );
    }

    //READ all
    // findall = getall
    public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM logadmin");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new LogAdmin(
                $row['idLogAdmin'],
                $row['DateHeureLogA'],
                $row['adresseIPLogA'],
                $row['requeteEnvoye'],
                $row['action'],
                $row['idAdmin']
            );
        }
        return $list;
    }

    //UPDATE
    public function update(): void
    {
        if ($this->idLogAdmin === null) return;
        $sql = "UPDATE logadmin
                SET DateHeureLogA = :dh,
                    adresseIPLogA = :ip,
                    requeteEnvoye = :req,
                    action = :action,
                    idAdmin = :idAdmin
                WHERE idLogAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':dh', $this->DateHeureLogA);
        $stmt->bindValue(':ip', $this->adresseIPLogA);
        $stmt->bindValue(':req', $this->requeteEnvoye, PDO::PARAM_INT);
        $stmt->bindValue(':action', $this->action);
        $stmt->bindValue(':idAdmin', $this->idAdmin, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->idLogAdmin, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
   public function delete($id) {
        $sql = "DELETE FROM logadmin WHERE idLogAdmin = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM logadmin WHERE idLogAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
