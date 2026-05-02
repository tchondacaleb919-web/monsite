<?php
session_start();
include 'db.php';

// sécurité
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

// requête clients + stats
$sql = "
SELECT 
    c.idClient,
    c.Nom_Client,
    COUNT(v.idVentes) AS nb_ventes,
    COALESCE(SUM(dv.Quantite * dv.Prix_ventes),0) AS total_achats
FROM Client c
LEFT JOIN Ventes v ON v.Client_idClient = c.idClient
LEFT JOIN Detail_ventes dv ON dv.Ventes_idVentes = v.idVentes
GROUP BY c.idClient
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Clients</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>GESTION</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produits.php">Produits</a>
    <a href="clients.php">Clients</a>
</div>

<div class="content">

<h1>👥 Liste des clients</h1>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">

<?php while($row = $result->fetch_assoc()): ?>

<div class="card-hover" style="padding:20px;background:#111827;border-radius:10px;color:white;">

    <h3><?= $row['Nom_Client'] ?></h3>

    <p>🧾 Ventes : <?= $row['nb_ventes'] ?></p>

    <p>💰 Total : <?= number_format($row['total_achats'],0,',',' ') ?> FCFA</p>

    <a href="client_detail.php?id=<?= $row['idClient'] ?>"
       style="color:#38bdf8;">
       🔍 Voir détails
    </a>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>