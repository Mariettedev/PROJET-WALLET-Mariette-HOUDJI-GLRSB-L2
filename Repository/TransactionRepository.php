<?php

require_once __DIR__ . "/../config/database.php";

class TransactionRepository {

    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    #sauvegarder une transaction
    public function save($walletCode, $montant, $type) {

        $sql = "INSERT INTO transactions (wallet_code, montant, dateHeure, type)
                VALUES (:wallet_code, :montant, NOW(), :type)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":wallet_code" => $walletCode,
            ":montant" => $montant,
            ":type" => $type
        ]);
    }

    #afficher toutes les transactions
    public function findAll() {

        $sql = "SELECT * FROM transactions ORDER BY dateHeure DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    #afficher les transactions d'un wallet
    public function findByWalletCode($code) {

        $sql = "SELECT * FROM transactions WHERE wallet_code = :code ORDER BY dateHeure DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":code" => $code]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}