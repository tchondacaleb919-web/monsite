<?php
session_start();
include 'db.php';

// sécurité
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

// récupérer ID client
if(!isset($_GET['id'])){
    die("Client introuvable");
}

$idClient = (int) $_GET['id'];

// récupérer nom client
$clientRes = $conn->query("SELECT Nom_Client FROM Client WHERE idClient = $idClient");
$client = $clientRes->fetch_assoc();

if(!$client){
    die("Client inexistant");
}

// requête détail ventes
$sql = "
SELECT 
    v.idVentes,
    v.Date_vente,
    p.Nom_Produit,
    dv.Quantite,
    dv.Prix_ventes,
    (dv.Quantite * dv.Prix_ventes) AS total
FROM Ventes v
JOIN Detail_ventes dv ON dv.Ventes_idVentes = v.idVentes
JOIN Produit p ON p.idProduit = dv.Produit_idProduit
WHERE v.Client_idClient = $idClient
ORDER BY v.Date_vente DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Détail client</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>GESTION</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="clients.php">Clients</a>
</div>

<div class="content">

<h1>📊 Détails de : <?= $client['Nom_Client'] ?></h1>

<table style="width:100%;color:white;border-collapse:collapse;">
<tr style="background:#1e293b;">
    <th>Date</th>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Prix</th>
    <th>Total</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr style="border-bottom:1px solid #333;">
    <td><?= $row['Date_vente'] ?></td>
    <td><?= $row['Nom_Produit'] ?></td>
    <td><?= $row['Quantite'] ?></td>

    <td>
        <?= number_format($row['Prix_ventes'],0,',',' ') ?> FCFA
    </td>

    <td style="color:#22c55e;">
        <?= number_format($row['total'],0,',',' ') ?> FCFA
    </td>
</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>