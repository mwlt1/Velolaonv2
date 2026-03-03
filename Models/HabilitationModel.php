<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class HabilitationModel
{
    private $connexion;

    public function __construct() {
        $this->connexion = Database::getConnection();
    }

    //CRUD 
    //Create
    public function create(): void
    {
        $sql = "INSERT INTO habilitation (role, niveauHabilitation)
                VALUES (:role, :niveau)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':role', $this->role);
        $stmt->bindValue(':niveau', $this->niveauHabilitation, PDO::PARAM_INT);
        $stmt->execute();
        $this->idHabilitation = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?Habilitation
    {
        $sql = "SELECT * FROM habilitation WHERE idHabilitation = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Habilitation(
            $row['idHabilitation'],
            $row['role'],
            $row['niveauHabilitation']
        );
    }

    //READ all
    // findall = getall
    public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM habilitation");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Habilitation(
                $row['idHabilitation'],
                $row['role'],
                $row['niveauHabilitation']
            );
        }
        return $list;
    }

    //UPDATE
    public function update(): void
    {
        if ($this->idHabilitation === null) return;
        $sql = "UPDATE habilitation
                SET role = :role,
                    niveauHabilitation = :niveau
                WHERE idHabilitation = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':role', $this->role);
        $stmt->bindValue(':niveau', $this->niveauHabilitation, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->idHabilitation, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
    public function delete($id) {
        $sql = "DELETE FROM habilitation WHERE idHabilitation = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM habilitation WHERE idHabilitation = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
