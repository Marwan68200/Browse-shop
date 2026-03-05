<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Msaouli Store</title>
  <link rel="icon" href="LOGO.png" type="image/x-icon">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="style 2.css">
  <link rel="stylesheet" href="style 5.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <?php include 'header.php'; ?>

  <main>
    <h2>🎮 Jeux vidéos</h2>
    <section class="produits">

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/71jgDq3JdbL._SL1280_.jpg" alt="Hyrule Warriors">
        <h3>Hyrule Warriors</h3>
        <p>Partez à l'assaut des hordes envahissant Hyrule</p>
        <span class="prix">59,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/51uIIOonM%2BL.jpg" alt="FIFA 18">
        <h3>FIFA 18</h3>
        <p>Ne suivez pas seulement la coupe du monde, vivez-la !</p>
        <span class="prix">49,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/610eXgjrusL.jpg" alt="Isaac Afterbirth">
        <h3>The Binding of Isaac: Afterbirth +</h3>
        <p>Échappez à la folie dans des donjons générés procéduralement</p>
        <span class="prix">39,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

    </section>
  </main>

  <?php include 'footer.php'; ?>
  <script src="panier.js"></script>
</body>
</html>
