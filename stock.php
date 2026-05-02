<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

if($_SESSION['role'] !== 'gerant'){
    die("⛔ Accès refusé");
}


// =============================
// ➕ AJOUTER STOCK
// =============================
if(isset($_POST['ajouter_stock'])){

    $idProduit = (int) $_POST['idProduit'];
    $quantite  = (int) $_POST['quantite'];

    // 🔒 sécurité quantité
    if($quantite > 1000){
        die("⛔ Quantité trop grande");
    }

    if($idProduit > 0 && $quantite > 0){

        // mise a jour stock
        $conn->query("
            UPDATE Stock
            SET Quantite_Stock = Quantite_Stock + $quantite
            WHERE Produit_idProduit = $idProduit
        ");
    }

    $_SESSION['msg'] = "✅ Stock ajouté";

    header("Location: stock.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Stock</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>GESTION</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produits.php">Produits</a>
    <a href="categories.php">Catégories</a>
    <a href="stock.php">Stock</a>
</div>

<div class="content">

<h1>📦 Stock</h1>

<!-- Message de succès -->
<?php 
if(isset($_SESSION['msg'])){
    echo "<p style='color:green'>".$_SESSION['msg']."</p>";
    unset($_SESSION['msg']);
}
?>

<?php
// récupération stock + produits
$sql = "
SELECT p.idProduit, p.Nom_Produit, s.Quantite_Stock
FROM Stock s
JOIN Produit p ON s.Produit_idProduit = p.idProduit
WHERE p.Statut = 1
";

$result = $conn->query($sql);
?>

<?php while($row = $result->fetch_assoc()): ?>

<div style="padding:15px;border:1px solid #ccc;margin-bottom:10px;">

    <h3><?= $row['Nom_Produit'] ?></h3>

    <p>Stock actuel : <b><?= $row['Quantite_Stock'] ?></b></p>

    <?php if($row['Quantite_Stock'] <= 5): ?>
        <p style="color:red;">⚠️ Stock faible</p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="idProduit" value="<?= $row['idProduit'] ?>">

        <input type="number" name="quantite" placeholder="Ajouter quantité" min="1" max="1000" required>

        <button name="ajouter_stock">➕ Ajouter stock</button>

    </form>

</div>

<?php endwhile; ?>

</div>

</body>
</html>
