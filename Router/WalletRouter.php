<?php

require_once __DIR__ . "/../controller/WalletController.php";

$action = $_GET['action'] ?? null;

try {

    switch ($action) {
        #creation du wallet
        case "create":
            $result = WalletController::submitCreateForm();
            echo $result ? "Wallet créé avec succès" : "Erreur création wallet";
            break;

        #depot
        case "depot":
            $result = WalletController::submitDepotForm();
            echo $result ? "Dépôt effectué avec succès" : "Erreur dépôt";
            break;

        #retrait
        case "retrait":
            $result = WalletController::submitRetraitForm();
            echo $result ? "Retrait effectué avec succès" : "Erreur retrait";
            break;

        #lister les transationns
        case "transactions":
            header('Content-Type: application/json');

            $data = WalletController::loadTransactions();
            echo json_encode($data, JSON_PRETTY_PRINT);
            break;
        #default
        default:
            echo "Action invalide";
            break;
    }

} catch (Exception $e) {
    echo "Erreur système : " . $e->getMessage();
}