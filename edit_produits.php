<?php
session_start();
include 'db.php';

// =============================
// SÉCURITÉ
// =============================
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'gerant'){
    die("⛔ Accès refusé");
}

// =============================
// RÉCUPÉRER PRODUIT
// =============================
$id = (int) $_GET['id'];

$result = $conn->query("
    SELECT * FROM Produit 
    WHERE idProduit = $id
");

$product = $result->fetch_assoc();

if(!$product){
    die("❌ Produit introuvable");
}

// =============================
// UPDATE PRODUIT
// =============================
if(isset($_POST['update'])){

    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorie = $_POST['categorie'];

    $conn->query("
        UPDATE Produit 
        SET 
            Nom_Produit='$nom',
            Prix_Produit='$prix',
            Categories_idCategories='$categorie'
        WHERE idProduit=$id
    ");

    header("Location: produits.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Modifier produit</title>
</head>

<body>

<h2>✏️ Modifier produit</h2>

<form method="POST">

    <input type="text" name="nom"
           value="<?= $product['Nom_Produit'] ?>" required>

    <input type="number" name="prix"
           value="<?= $product['Prix_Produit'] ?>" required>

    <select name="categorie">

        <?php
        $cats = $conn->query("SELECT * FROM Categories");

        while($cat = $cats->fetch_assoc()){
            $selected = ($cat['idCategories'] == $product['Categories_idCategories']) ? "selected" : "";
            echo "<option value='{$cat['idCategories']}' $selected>
                    {$cat['Nom_Categories']}
                  </option>";
        }
        ?>

    </select>

    <button name="update">Modifier</button>

</form>

</body>
</html>