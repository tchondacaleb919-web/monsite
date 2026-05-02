<?php
session_start();
include 'db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =============================
// LOGIN UNIQUEMENT
// =============================
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $mdp = $_POST['motdepasse'];

    $sql = "SELECT * FROM Utilisateur WHERE Email_Utilisateur='$email'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($mdp, $user['Mot_Passe'])){

            // SESSION USER
            $_SESSION['nom'] = $user['Nom_Utilisateur'];
            $_SESSION['role'] = ($user['Roles_idRoles'] == 1) ? 'gerant' : 'caissier';
            $_SESSION['idUtilisateur'] = $user['idUtilisateur'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "❌ Mot de passe incorrect";
        }

    } else {
        $error = "❌ Utilisateur introuvable";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#111827;
    padding:30px;
    border-radius:15px;
    width:320px;
    box-shadow:0 10px 30px rgba(0,0,0,0.6);
}

h2{
    color:#38bdf8;
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    background:#1e293b;
    color:white;
}

button{
    width:100%;
    padding:10px;
    background:#38bdf8;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.error{color:red;text-align:center;}
</style>

</head>

<body>

<div class="box">

<h2>🔐 Connexion</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="motdepasse" placeholder="Mot de passe" required>
    <button name="login">Se connecter</button>
</form>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

</div>

</body>
</html>