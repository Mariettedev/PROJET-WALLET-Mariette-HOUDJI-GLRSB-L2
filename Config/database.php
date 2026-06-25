<?php

class Database {

    private static ?PDO $conn = null;
    #connexion a la base de donnees 
    public static function connect(): PDO {

        if (self::$conn === null) {

            try {
                self::$conn = new PDO(
                    "mysql:host=localhost;dbname=wallet_db;charset=utf8",
                    "root",
                    "",
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {
                die("Erreur connexion base de données : " . $e->getMessage());
            }
        }

        return self::$conn;
    }
}