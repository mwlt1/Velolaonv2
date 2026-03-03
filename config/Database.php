<?php
class Database {
    private static $instance = null;
    
    public static function getConnection() {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO("mysql:host=localhost;dbname=velolaon;charset=utf8", 'root', '');
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
//A supprimer lors du déploiement du site (souvenez vous de votre cours sur le code sécurisé)
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
?>
