<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

if($_SESSION['role'] !== 'gerant' && $_SESSION['role'] !== 'caissier'){
    die("⛔ Accès refusé");
}

include 'db.php';


// =============================
// 🗑️ SUPPRESSION PRODUIT (SOFT DELETE)
// =============================
if(isset($_GET['delete'])){

    if($_SESSION['role'] !== 'gerant'){
        die("⛔ Accès refusé");
    }

    $id = (int) $_GET['delete'];

    $conn->query("
        UPDATE Produit 
        SET Statut = 0 
        WHERE idProduit = $id
    ");

    header("Location: produits.php");
    exit();
}


// =============================
// ➕ AJOUT PRODUIT
// =============================
if(isset($_POST['ajouter_produit'])){

    if($_SESSION['role'] !== 'gerant'){
        die("⛔ Accès refusé");
    }

    $nom = $_POST['nom_produit'];
    $prix = $_POST['prix_produit'];
    $categorie = $_POST['categorie_id'];
    $stock = $_POST['stock'];

    if(!empty($nom) && !empty($prix) && !empty($categorie)){

        $conn->query("
            INSERT INTO Produit (Nom_Produit, Prix_Produit, Categories_idCategories, Statut)
            VALUES ('$nom','$prix','$categorie',1)
        ");

        $idProduit = $conn->insert_id;

        $conn->query("
            INSERT INTO Stock (Produit_idProduit, Quantite_Stock)
            VALUES ($idProduit,'$stock')
        ");

        header("Location: produits.php");
        exit();
    }
}


// =============================
// ✏️ MODIFIER PRODUIT
// =============================
if(isset($_POST['modifier_produit'])){

    if($_SESSION['role'] !== 'gerant'){
        die("⛔ Accès refusé");
    }

    $id = (int) $_POST['idProduit'];
    $nom = $_POST['nom_produit'];
    $prix = $_POST['prix_produit'];
    $categorie = $_POST['categorie_id'];

    $conn->query("
        UPDATE Produit 
        SET Nom_Produit='$nom',
            Prix_Produit='$prix',
            Categories_idCategories='$categorie'
        WHERE idProduit=$id
    ");

    header("Location: produits.php");
    exit();
}


// =============================
// 💳 VENTE
// =============================
if(isset($_POST['vendre'])){

    $idProduit = (int) $_POST['idProduit'];
    $quantite  = (int) $_POST['quantite'];
    $nomClient = $_POST['nom_client'];

    if($idProduit <= 0 || $quantite <= 0 || empty($nomClient)){
        die("❌ Données invalides");
    }

    $stockRes = $conn->query("
        SELECT Quantite_Stock 
        FROM Stock 
        WHERE Produit_idProduit = $idProduit
    ");

    $stockData = $stockRes->fetch_assoc();
    $stockDisponible = (int)$stockData['Quantite_Stock'];

    if($quantite > $stockDisponible){
        die("⛔ Stock insuffisant");
    }

    $resClient = $conn->query("SELECT idClient FROM Client WHERE Nom_Client='$nomClient'");

    if($resClient->num_rows > 0){
        $client = $resClient->fetch_assoc();
        $idClient = $client['idClient'];
    } else {
        $conn->query("INSERT INTO Client (Nom_Client) VALUES ('$nomClient')");
        $idClient = $conn->insert_id;
    }

    $res = $conn->query("SELECT Prix_Produit FROM Produit WHERE idProduit=$idProduit");
    $prod = $res->fetch_assoc();
    $prix = (float)$prod['Prix_Produit'];

    $idUser = $_SESSION['idUtilisateur'];

    $conn->query("
        INSERT INTO Ventes (utilisateur_idutilisateur, Date_vente, Client_idClient)
        VALUES ($idUser, NOW(), $idClient)
    ");

    $idVente = $conn->insert_id;

    $conn->query("
        INSERT INTO Detail_ventes 
        (Produit_idProduit, Ventes_idVentes, Quantite, Prix_ventes)
        VALUES ($idProduit, $idVente, $quantite, $prix)
    ");

    $conn->query("
        UPDATE Stock 
        SET Quantite_Stock = Quantite_Stock - $quantite
        WHERE Produit_idProduit = $idProduit
    ");

    header("Location: produits.php");
    exit();
}


// =============================
// PRODUITS
// =============================
$result = $conn->query("
SELECT p.idProduit, p.Nom_Produit, p.Prix_Produit, c.Nom_Categories
FROM Produit p
LEFT JOIN Categories c ON p.Categories_idCategories = c.idCategories
WHERE p.Statut = 1
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Produits</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>GESTION</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="produits.php">Produits</a>
</div>

<div class="content">

<h1>📦 Produits</h1>

<!-- =============================
     ➕ FORMULAIRE AJOUT PRODUIT
============================= -->
<?php if(trim($_SESSION['role']) === 'gerant'): ?>

<div style="
background:#111827;
padding:20px;
border-radius:10px;
margin-bottom:20px;
">

<h2 style="color:#38bdf8;">➕ Ajouter produit</h2>

<form method="POST">

    <input type="text" name="nom_produit" placeholder="Nom produit" required>

    <input type="number" name="prix_produit" placeholder="Prix" required>

    <input type="number" name="stock" placeholder="Stock initial" required>

    <select name="categorie_id" required>
        <?php
        $cats = $conn->query("SELECT * FROM Categories");
        while($cat = $cats->fetch_assoc()){
            echo "<option value='{$cat['idCategories']}'>{$cat['Nom_Categories']}</option>";
        }
        ?>
    </select>

    <button name="ajouter_produit">Ajouter</button>

</form>

</div>

<?php endif; ?>


<!-- =============================
     📦 LISTE PRODUITS
============================= -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;">

<?php while($row = $result->fetch_assoc()): ?>

<div class="card-hover" style="padding:20px;">

    <h3><?= $row['Nom_Produit'] ?></h3>
    <p>💰 <?= $row['Prix_Produit'] ?> FCFA</p>
    <p>🏷️ <?= $row['Nom_Categories'] ?></p>

    <!-- 🗑️ SUPPRIMER + ✏️ MODIFIER -->
    <?php if($_SESSION['role'] == 'gerant'): ?>

        <a href="?delete=<?= $row['idProduit'] ?>" style="color:red;">
            🗑️ Supprimer
        </a>

        <a href="edit_produits.php?id=<?= $row['idProduit'] ?>"
           style="color:orange; margin-left:10px;">
            ✏️ Modifier
        </a>

    <?php endif; ?>

    <!-- 💳 VENTE -->
    <form method="POST">

        <input type="hidden" name="idProduit" value="<?= $row['idProduit'] ?>">

        <input type="text" name="nom_client" placeholder="Nom client" required>

        <input type="number" name="quantite" placeholder="Quantité" required>

        <button name="vendre">💳 Vendre</button>

    </form>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>