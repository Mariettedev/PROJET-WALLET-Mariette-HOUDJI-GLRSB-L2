<?php

require_once __DIR__ . "/../service/WalletService.php";

final class WalletController {

    private WalletService $service;

    public function __construct() {
        $this->service = new WalletService();
    }

    #creation du wallet
    public function createWallet() {

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $code = trim($_POST['code'] ?? '');
        $solde = (float) ($_POST['solde'] ?? 0);

        return $this->service->createWallet(
            $nom,
            $prenom,
            $telephone,
            $code,
            $solde
        );
    }
    #depot
    public function depot() {

        $telephone = trim($_POST['telephone'] ?? '');
        $montant = (float) ($_POST['montant'] ?? 0);

        return $this->service->depot(
            $telephone,
            $montant
        );
    }

    #retrait
    public function retrait() {

        $telephone = trim($_POST['telephone'] ?? '');
        $montant = (float) ($_POST['montant'] ?? 0);

        return $this->service->retrait(
            $telephone,
            $montant
        );
    }
    #liste des transactions
    public function transactions() {
        return $this->service->getTransactions();
    }
}