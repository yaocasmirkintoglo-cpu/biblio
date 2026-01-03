<?php
include 'connexion.php';

if (!isset($_GET['id'])) {
    echo "Livre non trouvé.";
    exit();
}

$id = (int) $_GET['id'];
$sql = "SELECT * FROM livres WHERE id = $id";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Livre introuvable.";
    exit();
}

$livre = mysqli_fetch_assoc($result);
$image = !empty($livre['image']) ? $livre['image'] : 'default.jpg';

$stock = $livre['nombre_exemplair'];
$badge = ($stock <= 2)
    ? '<span class="badge danger">Stock limité</span>'
    : '<span class="badge success">Disponible</span>';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails du livre</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: white;
            color: #fff;
        }

        * {
            color: #00022E;
        }

        .card {
            width: 900px;
            max-width: 95%;
            display: flex;
            background: #FF4D00;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .6);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, .8);
        }

        .card img {
            width: 300px;
            object-fit: cover;
        }

        .content {
            padding: 30px;
            flex: 1;
        }

        h2 {
            margin-top: 0;
            color: #00022E;
        }

        .info {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .info strong {
            color: #00022E;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .badge.success {
            background: green;
            color: white;
        }

        .badge.danger {
            background: #ee5253;
            color: #fff;
        }

        .actions {
            margin-top: 25px;
        }

        button {
            background: #2e86de;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: background .3s;
        }

        button:hover {
            background: blue;
        }

        a {
            color: #00022E;
            text-decoration: none;
            margin-right: 20px;
        }

        a:hover {
            text-decoration: underline;
        }

        @media(max-width:700px) {
            .card {
                flex-direction: column;
            }

            .card img {
                width: 100%;
                height: 300px;
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <!-- IMAGE -->
        <img src="images/<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">

        <!-- CONTENU -->
        <div class="content">
            <?= $badge ?>

            <h2><?= htmlspecialchars($livre['titre']) ?></h2>

            <div class="info"><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></div>
            <div class="info"><strong>Maison d’édition :</strong> <?= htmlspecialchars($livre['maison_edition']) ?></div>

            <div class="info">
                <strong>Description :</strong><br>
                <?= nl2br(htmlspecialchars($livre['description'])) ?>
            </div>

            <div class="info">
                <strong>Exemplaires disponibles :</strong> <?= $stock ?>
            </div>

            <div class="actions">
                <form action="ajouter_liste.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_livre" value="<?= $livre['id'] ?>">
                    <button type="submit">📘 Ajouter à ma liste</button>
                </form>

                <br><br>

                <a href="catalogue.php">⬅ Catalogue</a>
                <a href="wishlist.php">📖 Ma liste</a>
            </div>
        </div>

    </div>

</body>

</html>