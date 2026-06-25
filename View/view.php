<?php
require_once __DIR__ . "/../service/WalletService.php";

$transactions = WalletService::getTransactions();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Wallet</title>

    <style>
        body {
            font-family: Arial;
            margin: 20px;
            background: #f5f5f5;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }

        button {
            background: #2c3e50;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        th {
            background: #2c3e50;
            color: white;
        }
    </style>
</head>

<body>

<h1> Gestion Wallet</h1>

<div class="container">

    <div class="box">
        <h2>Créer Wallet</h2>

        <form method="POST" action="../router/walletRouter.php?action=create">

            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="text" name="telephone" placeholder="Téléphone" required>
            <input type="text" name="code" placeholder="Code Wallet" required>
            <input type="number" name="solde" placeholder="Solde initial" required>

            <button type="submit">Créer</button>
        </form>
    </div>

    <div class="box">

        <h2>Dépôt</h2>
        <form method="POST" action="../router/walletRouter.php?action=depot">
            <input type="text" name="telephone" placeholder="Téléphone" required>
            <input type="number" name="montant" placeholder="Montant dépôt" required>
            <button type="submit">Déposer</button>
        </form>

        <hr>

        <h2>Retrait</h2>
        <form method="POST" action="../router/walletRouter.php?action=retrait">
            <input type="text" name="telephone" placeholder="Téléphone" required>
            <input type="number" name="montant" placeholder="Montant retrait" required>
            <button type="submit">Retirer</button>
        </form>

    </div>

</div>


<div class="box" style="margin-top:20px;">
    <h2> Transactions</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Wallet Code</th>
            <th>Montant</th>
            <th>Type</th>
            <th>Date</th>
        </tr>

        <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= $t['wallet_code'] ?></td>
                <td><?= $t['montant'] ?></td>
                <td><?= $t['type'] ?></td>
                <td><?= $t['dateHeure'] ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>