<?php
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $mdp = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO lecteurs (nom, email, mot_de_passe)
            VALUES ('$nom', '$email', '$mdp')";

    if (mysqli_query($con, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        $erreur = "Email déjà utilisé";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: white;
        }

        .card {
            background: #FF4D00;
            padding: 30px;
            border-radius: 15px;
            width: 380px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .6);
            color: #fff;
        }

        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #00022E;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #54a0ff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: blue;
        }

        .error {
            color: #ee5253;
            text-align: center;
            margin-bottom: 15px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #1dd1a1;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>📝 Inscription</h2>

        <?php if (isset($erreur)): ?>
            <div class="error"><?= $erreur ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="nom" placeholder="Nom complet" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">S’inscrire</button>
        </form>

        <a href="login.php">Déjà un compte ? Connexion</a>
    </div>

</body>

</html>