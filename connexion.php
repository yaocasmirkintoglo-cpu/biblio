<?php
$con = new mysqli("localhost", "root", "", "bibliodata");
if ($con->connect_error) {
    die("Erreur de connexion: " . $con->connect_error);
} else {
    echo "";
}
