<?php
include 'connexion.php';

$sql = "SELECT * FROM livres";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Catalogue des livres</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        header {
            background-color: #FF4D00;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav ul {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            list-style: none;
            background-color: #FF4D00;
            margin: 0;
            padding: 10px 0;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav ul li a:hover,
        nav ul li a.active {
            background-color: #00022E;
            margin: 0 15px;
            padding: 10px 15px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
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
            font-size: 18px;
        }

        .card p {
            margin: 0 0 15px;
            color: #555;
        }

        .card a {
            display: inline-block;
            background: #00022E;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .card a:hover {
            background: #27ae60;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <header>
        <h1>📘 MyBiblio</h1>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="catalogue.php" class="active">Catalogue</a></li>
                <li><a href="wishlist.php">Ma liste</a></li>
            </ul>
    </header>
    <h2>📚 Catalogue des livres</h2>

    <div class="container">
        <?php while ($livre = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <img src="images/<?php echo $livre['image']; ?>" alt="Couverture">

                <div class="card-body">
                    <h3><?php echo $livre['titre']; ?></h3>
                    <p>Auteur : <?php echo $livre['auteur']; ?></p>

                    <a href="details.php?id=<?php echo $livre['id']; ?>">
                        Voir les détails
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

</body>

</html>