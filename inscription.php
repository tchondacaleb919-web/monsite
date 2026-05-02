<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost","root","","mydb");

if ($_SERVER["REQUEST_METHOD"]=="POST"){

$nom = $_POST['nom'];
$email = $_POST['email'];
$pass = $_POST['motdepasse'];
$role = $_POST['role'];

$sql = "INSERT INTO Utilisateur 
(Nom_Utilisateur, Email_Utilisateur, Mot_Passe, Roles_idRoles)
VALUES ('$nom','$email','$pass','$role')";

if($conn->query($sql)){
echo "Inscription réussie";
}else{
echo "Erreur : ".$conn->error;
}

}
?>

<h2>Inscription</h2>

<form method="post">
Nom : <input type="text" name="nom"><br><br>

Email : <input type="email" name="email"><br><br>

Mot de passe : <input type="password" name="motdepasse"><br><br>

Rôle :
<select name="role">
<option value="1">Gérant</option>
<option value="2">Caissier</option>
</select><br><br>

<button type="submit">S'inscrire</button>

</form>
