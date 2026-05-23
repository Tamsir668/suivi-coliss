<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "suivi_colis";

$conn = mysqli_connect($host, $user, $password, $dbname);

if(!$conn){
    die("Erreur de connexion");
}

?>
