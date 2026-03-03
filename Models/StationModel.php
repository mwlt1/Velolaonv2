<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/Database.php';
require_once 'entities/Station.php';

class StationModel
{
    private PDO $connexion;

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    /**
     * Retourne toutes les stations (liste)
     */
    public function findAll(): array
    {
        $stmt = $this->connexion->query("SELECT * FROM station ORDER BY idStation DESC");
        $stations = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $stations[] = new Station(
                (int)$row['idStation'],
                (string)$row['nomStation'],
                (float)$row['coordoGPSLatitude'],
                (float)$row['coordoGPSLongitude'],
                (int)$row['nbEmplacementsTotal']
            );
        }

        return $stations;
    }

    /**
     * Récupère une station par ID
     */
    public function getIdStation(int $id): ?Station
    {
        $sql = "SELECT * FROM station WHERE idStation = :id";
        $stmt = $this->connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Station(
            (int)$row['idStation'],
            (string)$row['nomStation'],
            (float)$row['coordoGPSLatitude'],
            (float)$row['coordoGPSLongitude'],
            (int)$row['nbEmplacementsTotal']
        );
    }

    /**
     * Insert (création)
     */
    public function insert(Station $station): int
    {
        $sql = "INSERT INTO station (nomStation, coordoGPSLatitude, coordoGPSLongitude, nbEmplacementsTotal)
                VALUES (:nom, :lat, :lng, :nb)";

        $stmt = $this->connexion->prepare($sql);
        $stmt->bindValue(':nom', $station->getNomStation());
        $stmt->bindValue(':lat', $station->getCoordoGPSLatitude());
        $stmt->bindValue(':lng', $station->getCoordoGPSLongitude());
        $stmt->bindValue(':nb', $station->getNbEmplacementsTotal(), PDO::PARAM_INT);
        $stmt->execute();

        return (int)$this->connexion->lastInsertId();
    }

    /**
     * Update
     */
    public function update(Station $station): bool
    {
        $sql = "UPDATE station
                SET nomStation = :nom,
                    coordoGPSLatitude = :lat,
                    coordoGPSLongitude = :lng,
                    nbEmplacementsTotal = :nb
                WHERE idStation = :id";

        $stmt = $this->connexion->prepare($sql);
        $stmt->bindValue(':nom', $station->getNomStation());
        $stmt->bindValue(':lat', $station->getCoordoGPSLatitude());
        $stmt->bindValue(':lng', $station->getCoordoGPSLongitude());
        $stmt->bindValue(':nb', $station->getNbEmplacementsTotal(), PDO::PARAM_INT);
        $stmt->bindValue(':id', $station->getIdStation(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Delete
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM station WHERE idStation = :id";
        $stmt = $this->connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}