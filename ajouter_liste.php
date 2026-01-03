<?php
include 'connexion.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_lecteur = $_SESSION['user_id'];

if (isset($_POST['id_livre'])) {

    $id_livre = (int) $_POST['id_livre'];

    // Vérifier si le livre est déjà dans la liste
    $check = mysqli_query(
        $con,
        "SELECT * FROM liste_lecture 
         WHERE id_livre = $id_livre 
         AND id_lecteur = $id_lecteur"
    );

    if (mysqli_num_rows($check) > 0) {
        // Déjà ajouté
        header("Location: wishlist.php");
        exit();
    }

    // Ajouter à la liste
    $sql = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprun)
            VALUES ($id_livre, $id_lecteur, CURDATE())";

    if (mysqli_query($con, $sql)) {
        header("Location: wishlist.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($con);
    }
}
