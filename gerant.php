<?php
session_start();

if(!isset($_SESSION['role'])){
    die("⛔ Non connecté");
}

if($_SESSION['role'] !== 'gerant'){
    die("⛔ Accès refusé : réservé au gérant");
}

echo "Bienvenue Gérant 🎉";
?>