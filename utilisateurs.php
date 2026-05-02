<?php
// =============================
// 🔥 AFFICHAGE DES ERREURS (DEBUG)
// =============================
ini_set('display_errors', 1);              // affiche les erreurs PHP
ini_set('display_startup_errors', 1);      // erreurs au démarrage
error_reporting(E_ALL);                    // affiche tout type d'erreur

// =============================
// 🔐 DÉMARRAGE SESSION
// =============================
session_start(); // permet d'utiliser $_SESSION

// =============================
// 📦 CONNEXION BASE DE DONNÉES
// =============================
include 'db.php'; // connexion MySQL

// =============================
// 🔒 SÉCURITÉ : UTILISATEUR CONNECTÉ
// =============================
if(!isset($_SESSION['role'])){
    die("⛔ Non connecté"); // stop si pas connecté
}

// =============================
// 🔒 SÉCURITÉ : SEUL GÉRANT AUTORISÉ
// =============================
if($_SESSION['role'] !== 'gerant'){
    die("⛔ Accès refusé"); // seul le gérant peut gérer utilisateurs
}

// =============================
// ➕ CRÉATION UTILISATEUR
// =============================
if(isset($_POST['create_user'])){

    // récupération des données du formulaire
    $nom = $_POST['nom'];
    $email = $_POST['email'];

    // 🔐 mot de passe HASHÉ (sécurisé)
    $mdp = password_hash($_POST['motdepasse'], PASSWORD_DEFAULT);

    $role = $_POST['role'];

    // =============================
    // 🎭 conversion rôle → ID
    // =============================
    if($role == 'gerant'){
        $roleId = 1;
    } else {
        $roleId = 2;
    }

    // =============================
    // 🔍 vérifier si email existe déjà
    // =============================
    $check = $conn->query("
        SELECT * FROM Utilisateur 
        WHERE Email_Utilisateur='$email'
    ");

    if($check->num_rows > 0){

        // erreur email déjà utilisé
        $error = "❌ Email déjà utilisé";

    } else {

        // =============================
        // 💾 insertion utilisateur
        // =============================
        $conn->query("
            INSERT INTO Utilisateur 
            (Nom_Utilisateur, Email_Utilisateur, Mot_Passe, Roles_idRoles)
            VALUES 
            ('$nom','$email','$mdp',$roleId)
        ");

        $success = "✅ Utilisateur créé avec succès";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Créer utilisateur</title>
</head>

<body>

<!-- =============================
     TITRE PAGE
============================= -->
<h2>👤 Créer un utilisateur</h2>

<!-- =============================
     MESSAGES ERREUR / SUCCESS
============================= -->
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>

<!-- =============================
     FORMULAIRE
============================= -->
<form method="POST">

    <!-- nom -->
    <input type="text" name="nom" placeholder="Nom" required><br><br>

    <!-- email -->
    <input type="email" name="email" placeholder="Email" required><br><br>

    <!-- mot de passe -->
    <input type="password" name="motdepasse" placeholder="Mot de passe" required><br><br>

    <!-- rôle -->
    <select name="role" required>
        <option value="caissier">Caissier</option>
        <option value="gerant">Gérant</option>
    </select><br><br>

    <!-- bouton submit -->
    <button name="create_user">Créer</button>

</form>

</body>
</html>