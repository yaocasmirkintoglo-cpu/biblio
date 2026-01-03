<?php
$conn = new mysqli("localhost", "root", "", "bibliodata");
if ($conn->connect_error) {
  die("Erreur de connexion : " . $conn->connect_error);
}

if (!isset($_GET['q']) || trim($_GET['q']) === '') {
  header("Location: index.html");
  exit;
}

$recherche = trim($_GET['q']);

$sql = "SELECT * FROM livres 
        WHERE titre LIKE ? OR auteur LIKE ?";
$stmt = $conn->prepare($sql);
$param = "%$recherche%";
$stmt->bind_param("ss", $param, $param);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Résultats de recherche</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f8;
    }

    header {
      background: #00022E;
      color: white;
      padding: 30px;
      text-align: center;
    }

    .container {
      padding: 30px;
      max-width: 1200px;
      margin: auto;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 280px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card h3 {
      margin: 0 0 10px;
      font-size: 18px;
      color: #00022E;
    }

    .card p {
      margin: 0 0 10px;
      color: #555;
      font-size: 14px;
    }

    .btn {
      display: inline-block;
      width: 100%;
      text-align: center;
      padding: 10px;
      background: #00022E;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn:hover {
      background: #1a1f5e;
    }

    .empty {
      text-align: center;
      font-size: 18px;
      color: #555;
    }

    .back {
      margin-top: 30px;
      text-align: center;
    }

    .back a {
      color: #00022E;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>

<body>

  <header>
    <h1>Résultats pour « <?= htmlspecialchars($recherche) ?> »</h1>
  </header>

  <div class="container">

    <?php if ($result->num_rows > 0): ?>
      <div class="grid">
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="card">
            <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="Couverture du livre">

            <div class="card-content">
              <h3><?= htmlspecialchars($row['titre']) ?></h3>
              <p><strong>Auteur :</strong> <?= htmlspecialchars($row['auteur']) ?></p>

              <a class="btn" href="details.php?id=<?= $row['id'] ?>">
                Voir les détails
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="empty">Aucun livre trouvé.</p>
    <?php endif; ?>

    <div class="back">
      <a href="index.php">⬅ Retour à l’accueil</a>
    </div>
  </div>

</body>

</html>

<?php
$stmt->close();
$conn->close();
?>