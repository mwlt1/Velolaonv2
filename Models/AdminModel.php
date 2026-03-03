<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class AdminModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM admin ORDER BY idAdmin DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CRUD
    // Create
    public function create(): void
    {
        $sql = "INSERT INTO admin (pseudo, mdpAdmin, hashAdmin, selAdmin)
                VALUES (:pseudo, :mdp, :hash, :sel)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':pseudo', $this->pseudo);
        $stmt->bindValue(':mdp', $this->mdpAdmin);
        $stmt->bindValue(':hash', $this->hashAdmin);
        $stmt->bindValue(':sel', $this->selAdmin);
        $stmt->execute();
        $this->idAdmin = $connexion->lastInsertId();
    }

    //READ one
    // ? = if abrégé
    public static function findById(int $id): ?Admin
    {
        $sql = "SELECT * FROM admin WHERE idAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Admin(
            $row['idAdmin'],
            $row['pseudo'],
            $row['mdpAdmin'],
            $row['hashAdmin'],
            $row['selAdmin']
        );
    }

    //UPDATE 
    public function update(): void
    {
        if ($this->idAdmin === null) return;
        $sql = "UPDATE admin
                SET pseudo = :pseudo,
                    mdpAdmin = :mdp,
                    hashAdmin = :hash,
                    selAdmin = :sel
                WHERE idAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':pseudo', $this->pseudo);
        $stmt->bindValue(':mdp', $this->mdpAdmin);
        $stmt->bindValue(':hash', $this->hashAdmin);
        $stmt->bindValue(':sel', $this->selAdmin);
        $stmt->bindValue(':id', $this->idAdmin, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE 
    public function delete($id) {
        $sql = "DELETE FROM 'admin' WHERE idAdmin = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM admin WHERE idAdmin = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
