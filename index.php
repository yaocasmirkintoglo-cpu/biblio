<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <title>Bibliothèque en ligne</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: white;
      margin: 0;
      padding: 0;
    }

    * {
      color: black;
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

    main {
      padding: 30px;
      max-width: 900px;
      margin: auto;
    }

    .description {
      background: transparent;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 5px;
    }

    .recherche {
      background: transparent;
      padding: 20px;
      border-radius: 5px;
    }

    input[type="text"] {
      background-color: #00022E;
      width: 70%;
      padding: 10px;
      color: white;
    }

    button {
      padding: 10px 15px;
      background: #FF4D00;
      color: black;
      border: none;
      cursor: pointer;
    }

    button:hover {
      background: #1a252f;
    }

    h2,
    h3 {
      font-size: 24px;
    }

    p,
    ul {
      font-size: 18px;
    }
  </style>
</head>

<body>
  <header>
    <h1>Bibliothèque en ligne</h1>
    <p>Bienvenue sur notre plateforme de gestion de livres</p>
    <nav>
      <ul>
        <li><a href="index.php" class="active">Accueil</a></li>
        <li><a href="catalogue.php">Catalogue</a></li>
        <li><a href="wishlist.php">Ma liste</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="description">
      <h2>À propos de la bibliothèque</h2>
      <p>
        Cette bibliothèque en ligne permet de consulter les livres
        disponibles, rechercher un ouvrage par son titre ou son auteur et
        gérer les emprunts.
      </p>

      <h3>Comment utiliser le site ?</h3>
      <ul>
        <li>Utilisez la barre de recherche pour trouver un livre</li>
        <li>Consultez la liste des livres disponibles</li>
        <li>Effectuez des emprunts si vous êtes inscrit</li>
      </ul>
    </div>

    <div class="recherche">
      <h2>Rechercher un livre</h2>

      <form action="results.php" method="GET">
        <input
          type="text"
          name="q"
          placeholder="Entrez le titre ou l’auteur du livre"
          required />
        <button type="submit">Rechercher</button>
      </form>
    </div>
  </main>
</body>

</html>