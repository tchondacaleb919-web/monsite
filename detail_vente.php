<?php
session_start();
include 'db.php';

if(!isset($_GET['id'])){
    die("ID manquant");
}

$idVente = (int) $_GET['id'];

// info vente
$vente = $conn->query("
SELECT v.*, c.Nom_Client
FROM Ventes v
LEFT JOIN Client c ON v.Client_idClient = c.idClient
WHERE v.idVentes = $idVente
")->fetch_assoc();

// détails produits
$details = $conn->query("
SELECT d.*, p.Nom_Produit
FROM Detail_ventes d
LEFT JOIN Produit p ON d.Produit_idProduit = p.idProduit
WHERE d.Ventes_idVentes = $idVente
");
?>

<h2>🧾 Détails vente</h2>

<p>👤 Client : <?= $vente['Nom_Client'] ?></p>
<p>📅 Date : <?= $vente['Date_vente'] ?></p>

<hr>

<?php while($row = $details->fetch_assoc()): ?>

<p>
📦 <?= $row['Nom_Produit'] ?> |
🔢 <?= $row['Quantite'] ?> |
💰 <?= $row['Prix_ventes'] ?>
</p>

<?php endwhile; ?>