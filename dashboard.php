<?php
// =============================
// SESSION SAFE START
// =============================
// Démarre la session seulement si elle n'existe pas déjà
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// =============================
// SECURITE : UTILISATEUR CONNECTÉ
// =============================
// Si aucun rôle en session → accès refusé
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

// =============================
// AFFICHAGE ERREURS (DEBUG)
// =============================
// Active les erreurs pour développement
ini_set('display_errors', 1);
error_reporting(E_ALL);

// =============================
// CONNEXION BASE DE DONNÉES
// =============================
include 'db.php';

// =============================
// 💰 TOTAL VENTES
// =============================
$totalVentes = $conn->query("
SELECT SUM(Quantite * Prix_ventes) as total
FROM Detail_ventes
")->fetch_assoc()['total'];

if(!$totalVentes){
    $totalVentes = 0;
}

// =============================
// 📦 TOTAL STOCK
// =============================
$totalStock = $conn->query("
SELECT SUM(Quantite_Stock) as total
FROM Stock
")->fetch_assoc()['total'];

if(!$totalStock){
    $totalStock = 0;
}



// =============================
// AJOUT PRODUIT (UNIQUEMENT GÉRANT)
// =============================
if(isset($_POST['ajouter_produit'])){

// sécurité : seul le gérant peut ajouter un produit
if($_SESSION['role'] != 'gerant'){
    die("⛔ Accès refusé");
}
    // Récupération des données formulaire
    $nom = $_POST['nom_produit'];
    $prix = $_POST['prix_produit'];
    $categorie = $_POST['categorie_id'];
    $stock = $_POST['stock'];

    // Vérifie que les champs obligatoires sont remplis
    if(!empty($nom) && !empty($prix) && !empty($categorie)){

        // Ajout du produit dans la table Produit
        $conn->query("INSERT INTO Produit (Nom_Produit, Prix_Produit, Categories_idCategories)
                      VALUES ('$nom','$prix','$categorie')");

        // Récupère l'ID du produit ajouté
        $idProduit = $conn->insert_id;

        // Ajout du stock lié au produit
        $conn->query("INSERT INTO Stock (Produit_idProduit, Quantite_Stock)
                      VALUES ('$idProduit','$stock')");
    }
}

// =============================
// TOTAL PRODUITS (STAT)
// =============================
$totalProduits = $conn->query("SELECT COUNT(*) as total FROM Produit")
                      ->fetch_assoc()['total'];

// =============================
// LISTE PRODUITS (AFFICHAGE)
// =============================
$resultListeProduits = $conn->query("
SELECT 
    p.Nom_Produit,
    p.Prix_Produit,
    c.Nom_Categories,
    s.Quantite_Stock
FROM Produit p
LEFT JOIN Categories c ON p.Categories_idCategories = c.idCategories
LEFT JOIN Stock s ON s.Produit_idProduit = p.idProduit
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<!-- CSS GLOBAL -->
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- =============================
     SIDEBAR MENU
============================= -->
<div class="sidebar">

    <h2>GESTION</h2>

    <!-- Dashboard visible pour tous -->
    <a href="dashboard.php">Dashboard</a>

    <!-- Menu gérant uniquement -->
    <?php if($_SESSION['role'] == 'gerant' || $_SESSION['role'] == 'caissier'): ?>
        <a href="produits.php">produits</a>
    <?php endif; ?>
        
    <?php if($_SESSION['role'] == 'gerant'): ?>
        <a href="utilisateurs.php">Utilisateurs</a>
        <a href="categories.php">Catégories</a>
        <a href="stock.php">Stock</a>
    <?php endif; ?>

    <!-- Ventes pour tous (gérant + caissier) -->
    <a href="ventes.php">Ventes</a>

</div>

<!-- =============================
     CONTENU PRINCIPAL
============================= -->
<div class="content">

<!-- BIENVENUE UTILISATEUR -->
<h1>
    Bienvenue <?php echo $_SESSION['nom'] ?? 'Utilisateur'; ?> 👋
</h1>

<!-- =============================
     CARDS STATISTIQUES
============================= -->
<div class="cards">

<div class="card card-hover">
    <h3>💰 Ventes</h3>
    <div class="value"><?php echo $totalVentes; ?> FCFA</div>
</div>

    <div class="card card-hover">
        <h3>📦 Produits</h3>
        <div class="value"><?php echo $totalProduits; ?></div>
    </div>

    <div class="card card-hover">
    <h3>📊 Stock</h3>
    <div class="value"><?php echo $totalStock; ?></div>
</div>

</div>

<!-- =============================
     PRODUITS (VISIBLE SELON RÔLE)
============================= -->
<?php if($_SESSION['role'] == 'gerant' || $_SESSION['role'] == 'caissier'): ?>

<h2 style="margin-top:40px;">Produits</h2>

<!-- GRID PRODUITS -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;">

    <!-- Boucle produits -->
    <?php while($row = $resultListeProduits->fetch_assoc()): ?>

    <div class="card-hover" style="
        background:linear-gradient(145deg,#0f172a,#111827);
        padding:20px;
        border-radius:15px;
        box-shadow:0 5px 20px rgba(0,0,0,0.5);
        transition:0.3s;
    ">

        <!-- Nom produit -->
        <h3 style="color:#38bdf8;">
            <?php echo $row['Nom_Produit']; ?>
        </h3>

        <!-- Prix -->
        <p>💰 <b><?php echo $row['Prix_Produit']; ?> FCFA</b></p>

        <!-- Catégorie -->
        <p>🏷️ <?php echo $row['Nom_Categories']; ?></p>

        <!-- Stock -->
        <p style="color:#94a3b8;">
            📦 Stock : <?php echo $row['Quantite_Stock']; ?>
        </p>

    </div>

    <?php endwhile; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>