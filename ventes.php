<?php
// =============================
// 🔐 DÉMARRAGE SESSION
// =============================
session_start(); // permet d'utiliser $_SESSION (login utilisateur)

// =============================
// 📦 CONNEXION BASE DE DONNÉES
// =============================
include 'db.php'; // connexion MySQL

// =============================
// 🔒 SÉCURITÉ : UTILISATEUR CONNECTÉ
// =============================
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté"); // stop si utilisateur pas connecté
}

// =============================
// 🧾 REQUÊTE : HISTORIQUE DES VENTES
// =============================
$sql = "
SELECT 
    v.idVentes,              -- ID de la vente
    v.Date_vente,            -- date de la vente
    c.Nom_Client,            -- nom du client
    u.Nom_Utilisateur        -- nom du caissier / utilisateur
FROM Ventes v

-- liaison avec la table Client
LEFT JOIN Client c ON v.Client_idClient = c.idClient

-- liaison avec la table Utilisateur
LEFT JOIN Utilisateur u ON v.utilisateur_idutilisateur = u.idUtilisateur

-- tri des ventes (les plus récentes en premier)
ORDER BY v.Date_vente DESC
";

// exécution de la requête
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<!-- titre de la page -->
<title>Ventes</title>

<!-- lien vers le CSS -->
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- =============================
     SIDEBAR MENU
============================= -->
<div class="sidebar">

    <!-- titre menu -->
    <h2>GESTION</h2>

    <!-- liens navigation -->
    <a href="dashboard.php">Dashboard</a>
    <a href="produits.php">Produits</a>
    <a href="ventes.php">Ventes</a>

</div>

<!-- =============================
     CONTENU PRINCIPAL
============================= -->
<div class="content">

<!-- titre page -->
<h1>🧾 Historique des ventes</h1>

<!-- =============================
     BOUCLE DES VENTES
============================= -->
<?php while($row = $result->fetch_assoc()): ?>

<div style="padding:15px;border:1px solid #ccc;margin-bottom:10px;">

    <!-- 👤 nom client -->
    <h3>👤 Client : <?= $row['Nom_Client'] ?></h3>

    <!-- 📅 date vente -->
    <p>📅 <?= $row['Date_vente'] ?></p>

    <!-- 👨‍💼 utilisateur qui a fait la vente -->
    <p>👨‍💼 Caissier : <?= $row['Nom_Utilisateur'] ?></p>

    <!-- 🔍 lien vers détails vente -->
    <a href="detail_vente.php?id=<?= $row['idVentes'] ?>">
        🔍 Voir détails
    </a>

</div>

<?php endwhile; ?>

</div>

</body>
</html>