<?php
session_start();
include 'connexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_lecteur = $_SESSION['user_id'];

$sql = "SELECT livres.*
        FROM liste_lecture
        JOIN livres ON livres.id = liste_lecture.id_livre
        WHERE liste_lecture.id_lecteur = $id_lecteur";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ma liste de lecture</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        header {
            background-color: #FF4D00;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            margin-top: 10px;
        }

        nav li {
            display: inline;
            margin: 0 15px;
        }

        nav li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav li a:hover,
        nav li a.active {
            background-color: #00022E;
            margin: 0 15px;
            padding: 10px 15px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* cartes */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, .1);
            overflow: hidden;
            text-align: center;
            transition: transform .3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        .card h3 {
            margin: 10px 0 5px;
        }

        .card p {
            color: #555;
            margin-bottom: 15px;
        }

        /* bouton retirer */
        .card form button {
            background: #ee5253;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .card form button:hover {
            background: #c0392b;
        }

        .top-links {
            text-align: end;
        }

        .top-links a {
            margin: 0 10px;
            text-decoration: none;
            color: #0984e3;
        }
    </style>
</head>

<body>
    <header>
        <h1>My Biblio</h1>
        <nav>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="catalogue.php">Catalogue</a></li>
            <li><a href="wishlist.php" class="active">Liste de lecture</a></li>
        </nav>
    </header>
    <div class="top-links">
        <a href="logout.php">🚪 Déconnexion</a>
    </div>

    <h2>📖 Ma liste de lecture</h2>

    <div class="container">

        <?php if (mysqli_num_rows($result) == 0): ?>
            <p style="grid-column:1/-1;text-align:center;">
                Aucun livre dans votre liste de lecture.
            </p>
        <?php endif; ?>

        <?php while ($livre = mysqli_fetch_assoc($result)):
            $image = !empty($livre['image']) ? $livre['image'] : 'default.jpg';
        ?>
            <div class="card">
                <img src="images/<?= htmlspecialchars($image) ?>" alt="Livre">

                <div class="card-body">
                    <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                    <p><?= htmlspecialchars($livre['auteur']) ?></p>

                    <form action="supprimer_wishlist.php" method="POST">
                        <input type="hidden" name="id_livre" value="<?= $livre['id'] ?>">
                        <button type="submit">❌ Retirer</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>

    </div>

</body>

</html>