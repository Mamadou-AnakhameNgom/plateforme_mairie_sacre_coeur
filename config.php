<?php
$_connect= mysqli_connect("localhost", "root", "", "mairie");

if (!$_connect) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

mysqli_set_charset($_connect, "utf8mb4");

session_start();
?>