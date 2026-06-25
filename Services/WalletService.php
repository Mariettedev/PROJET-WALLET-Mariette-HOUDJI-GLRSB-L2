<?php

require_once "../Repository/WalletRepository.php";
require_once "../Repository/TransactionRepository.php";

class WalletService {

    private $walletRepo;
    private $transactionRepo;

    public function __construct(){

        $this->walletRepo =
            new WalletRepository();

        $this->transactionRepo =
            new TransactionRepository();
    }

    public function creerWallet(
        $nom,
        $prenom,
        $telephone,
        $code,
        $solde
    ){

        if(empty($nom) || empty($prenom)){
            return "Nom et prénom obligatoires";
        }

        if(empty($telephone)){
            return "Téléphone obligatoire";
        }

        if($solde < 0){
            return "Solde invalide";
        }

        $this->walletRepo->insert(
            $nom,
            $prenom,
            $telephone,
            $code,
            $solde
        );

        return "Wallet créé";
    }

    public function depot(
        $telephone,
        $montant
    ){

        $wallet=
        $this->walletRepo
             ->findByTelephone($telephone);

        if(!$wallet){
            return "Wallet introuvable";
        }

        if($montant<=0){
            return "Montant invalide";
        }

        $nouveauSolde=
        $wallet["solde"]+$montant;

        $this->walletRepo
             ->updateSolde(
                 $wallet["id"],
                 $nouveauSolde
             );

        $this->transactionRepo
             ->insert(
                 $wallet["code"],
                 $montant,
                 "DEPOT",
                 $wallet["id"]
             );

        return "Dépôt effectué";
    }

    public function retrait(
        $telephone,
        $montant
    ){

        $wallet=
        $this->walletRepo
             ->findByTelephone($telephone);

        if(!$wallet){
            return "Wallet introuvable";
        }

        if($montant<=0){
            return "Montant invalide";
        }

        $frais=$montant*0.01;

        if($frais>5000){
            $frais=5000;
        }

        $total=$montant+$frais;

        if($wallet["solde"]<$total){
            return "Solde insuffisant";
        }

        $nouveauSolde=
        $wallet["solde"]-$total;

        $this->walletRepo
             ->updateSolde(
                 $wallet["id"],
                 $nouveauSolde
             );

        $this->transactionRepo
             ->insert(
                 $wallet["code"],
                 $montant,
                 "RETRAIT",
                 $wallet["id"]
             );

        return "Retrait effectué";
    }

    public function listerTransactions(){

        return $this->transactionRepo
                    ->findAll();
    }
}
?>