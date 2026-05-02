<?php
// =============================
// SESSION + SECURITE
// =============================
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'db.php';

// 🔒 sécurité connexion
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

// 🔒 sécurité rôle (SEUL GÉRANT)
if($_SESSION['role'] !== 'gerant'){
    die("⛔ Accès refusé");
}

// =============================
// AJOUT CATEGORIE
// =============================
if(isset($_POST['ajouter_categorie'])){

    $nom = $_POST['nom'];

    if(!empty($nom)){
        $conn->query("INSERT INTO Categories (Nom_Categories) VALUES ('$nom')");
    }
}

// =============================
// ✏️ MODIFIER CATEGORIE
// =============================
if(isset($_POST['modifier_categorie'])){

    $id = (int) $_POST['idCategorie'];
    $nom = $_POST['nom_categorie'];

    if(!empty($nom)){
        $conn->query("
            UPDATE Categories
            SET Nom_Categories = '$nom'
            WHERE idCategories = $id
        ");
    }

    header("Location: categories.php");
    exit();
}

// =============================
// RECUPERATION LISTE
// =============================
$result = $conn->query("SELECT * FROM Categories");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Catégories</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>GESTION</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="produits.php">Produits</a>
    <a href="categories.php">Catégories</a>
    <a href="stock.php">Stock</a>
</div>

<!-- CONTENT -->
<div class="content">

<h1>🏷️ Catégories</h1>

<!-- =============================
     FORMULAIRE AJOUT
============================= -->
<h2>➕ Ajouter une catégorie</h2>

<form method="POST" style="margin-bottom:20px;">
    <input type="text" name="nom" placeholder="Nom catégorie" required>
    <button type="submit" name="ajouter_categorie">Ajouter</button>
</form>

<!-- =============================
     LISTE CATEGORIES
============================= -->
<h2>📋 Liste des catégories</h2>

<?php while($row = $result->fetch_assoc()): ?>

<div class="card" style="
    background:#111827;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
">

    <!-- NOM -->
    <b><?= $row['Nom_Categories']; ?></b>

    <!-- BOUTON MODIFIER -->
    <button onclick="toggleForm(<?= $row['idCategories'] ?>)">
        ✏️ Modifier
    </button>

    <!-- FORMULAIRE MODIFICATION -->
    <form method="POST"
          id="form<?= $row['idCategories'] ?>"
          style="display:none;margin-top:10px;">

        <input type="hidden"
               name="idCategorie"
               value="<?= $row['idCategories'] ?>">

        <input type="text"
               name="nom_categorie"
               value="<?= $row['Nom_Categories']; ?>"
               required>

        <button name="modifier_categorie">
            💾 Enregistrer
        </button>

    </form>

</div>

<?php endwhile; ?>

</div>

<script>
function toggleForm(id){
    let f = document.getElementById("form"+id);

    if(f.style.display === "none"){
        f.style.display = "block";
    } else {
        f.style.display = "none";
    }
}
</script>

</body>
</html>