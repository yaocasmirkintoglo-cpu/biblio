<?php
session_start();
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $mdp = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM lecteurs WHERE email='$email'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            header("Location: catalogue.php");
            exit();
        }
    }
    $erreur = "Email ou mot de passe incorrect";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion</title>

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
            width: 550px;
            height: 300px;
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
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1dd1a1;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: green;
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
            color: blue;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>🔐 Connexion</h2>

        <?php if (isset($erreur)): ?>
            <div class="error"><?= $erreur ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>

        <a href="register.php">Créer un compte</a>
    </div>

</body>

</html>