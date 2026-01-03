<?php
session_start();
include 'connexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_livre = (int) $_POST['id_livre'];
$id_lecteur = $_SESSION['user_id'];

$sql = "DELETE FROM liste_lecture
        WHERE id_livre = $id_livre
        AND id_lecteur = $id_lecteur";

mysqli_query($con, $sql);

header("Location: wishlist.php");
