<?php

require_once __DIR__ . "/../config/database.php";

class WalletRepository {

    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    #creation de wallet
    public function create($nom, $prenom, $telephone, $code, $solde) {

        $sql = "INSERT INTO wallets (nom, prenom, telephone, code, solde)
                VALUES (:nom, :prenom, :telephone, :code, :solde)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nom" => $nom,
            ":prenom" => $prenom,
            ":telephone" => $telephone,
            ":code" => $code,
            ":solde" => $solde
        ]);
    }

   #trouver un wallet par telephone
    public function findByTelephone($telephone) {

        $sql = "SELECT * FROM wallets WHERE telephone = :telephone";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":telephone" => $telephone]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    #trouver un wallet par code
    public function findByCode($code) {

        $sql = "SELECT * FROM wallets WHERE code = :code";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":code" => $code]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    #mettre à jour le solde
    public function updateSolde($telephone, $newSolde) {

        $sql = "UPDATE wallets SET solde = :solde WHERE telephone = :telephone";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":solde" => $newSolde,
            ":telephone" => $telephone
        ]);
    }
}