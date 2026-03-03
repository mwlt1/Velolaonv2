<?php

/* Chemin absolu !
__DIR__ = C:\wamp64\www\Velolaon\Models
dirname(__DIR__) = C:\wamp64\www\Velolaon
require_once dirname(__DIR__) . '/config/Database.php';*/
require_once dirname(__DIR__) . '/config/Database.php';


class UtilisateurModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    /*public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM utilisateur");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }**/


    //CRUD
    //CREATE
    public function create(): void
    {
        $sql = "INSERT INTO utilisateur
                (nom_utilisateur, prenom_utilisateur, email_utilisateur, telephone_utilisateur,
                 adresse_utilisateur, cp_utilisateur, ville_utilisateur,
                 mdp_utilisateur, hashmdp_utilisateur, selmdp_utilisateur, datedebutAbo)
                VALUES
                (:nom, :prenom, :email, :tel,
                 :adresse, :cp, :ville,
                 :mdp, :hash, :sel, :dateAbo)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $this->nom_utilisateur);
        $stmt->bindValue(':prenom', $this->prenom_utilisateur);
        $stmt->bindValue(':email', $this->email_utilisateur);
        $stmt->bindValue(':tel', $this->telephone_utilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':adresse', $this->adresse_utilisateur);
        $stmt->bindValue(':cp', $this->cp_utilisateur);
        $stmt->bindValue(':ville', $this->ville_utilisateur);
        $stmt->bindValue(':mdp', $this->mdp_utilisateur);
        $stmt->bindValue(':hash', $this->hashmdp_utilisateur);
        $stmt->bindValue(':sel', $this->selmdp_utilisateur);
        $stmt->bindValue(':dateAbo', $this->datedebutAbo);
        $stmt->execute();
        $this->idUtilisateur = $connexion->lastInsertId();
    }

    //READ one
    public static function findById(int $id): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateur WHERE idUtilisateur = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Utilisateur(
            $row['idUtilisateur'],
            $row['nom_utilisateur'],
            $row['prenom_utilisateur'],
            $row['email_utilisateur'],
            $row['telephone_utilisateur'],
            $row['adresse_utilisateur'],
            $row['cp_utilisateur'],
            $row['ville_utilisateur'],
            $row['mdp_utilisateur'],
            $row['hashmdp_utilisateur'],
            $row['selmdp_utilisateur'],
            $row['datedebutAbo']
        );
    }

    //READ all
    // findall = getall
    public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM utilisateur");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    /*public static function findAll(): array
    {
        $stmt = $connexion->query("SELECT * FROM utilisateur");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = new Utilisateur(
                $row['idUtilisateur'],
                $row['nom_utilisateur'],
                $row['prenom_utilisateur'],
                $row['email_utilisateur'],
                $row['telephone_utilisateur'],
                $row['adresse_utilisateur'],
                $row['cp_utilisateur'],
                $row['ville_utilisateur'],
                $row['mdp_utilisateur'],
                $row['hashmdp_utilisateur'],
                $row['selmdp_utilisateur'],
                $row['datedebutAbo']
            );
        }
        return $list;
    }*/

    //UPDATE
    public function update(): void
    {
        if ($this->idUtilisateur === null) return;
        $sql = "UPDATE utilisateur
                SET nom_utilisateur = :nom,
                    prenom_utilisateur = :prenom,
                    email_utilisateur = :email,
                    telephone_utilisateur = :tel,
                    adresse_utilisateur = :adresse,
                    cp_utilisateur = :cp,
                    ville_utilisateur = :ville,
                    mdp_utilisateur = :mdp,
                    hashmdp_utilisateur = :hash,
                    selmdp_utilisateur = :sel,
                    datedebutAbo = :dateAbo
                WHERE idUtilisateur = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':nom', $this->nom_utilisateur);
        $stmt->bindValue(':prenom', $this->prenom_utilisateur);
        $stmt->bindValue(':email', $this->email_utilisateur);
        $stmt->bindValue(':tel', $this->telephone_utilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':adresse', $this->adresse_utilisateur);
        $stmt->bindValue(':cp', $this->cp_utilisateur);
        $stmt->bindValue(':ville', $this->ville_utilisateur);
        $stmt->bindValue(':mdp', $this->mdp_utilisateur);
        $stmt->bindValue(':hash', $this->hashmdp_utilisateur);
        $stmt->bindValue(':sel', $this->selmdp_utilisateur);
        $stmt->bindValue(':dateAbo', $this->datedebutAbo);
        $stmt->bindValue(':id', $this->idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
    }

    //DELETE
   public function delete($id) {
        $sql = "DELETE FROM utilisateur WHERE id = :id";
        $stmt = $this->connexion->prepare($sql);
        // On lie le paramètre pour éviter les injections SQL
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
    }

    /*//supprimer directement sans créer d'objet
    public static function deleteById(int $id): void
    {
        $sql = "DELETE FROM utilisateur WHERE idUtilisateur = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }*/
}
