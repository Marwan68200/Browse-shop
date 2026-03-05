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
    <h2>🧸 Jeux et jouets</h2>
    <section class="produits">

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/71NbeqPm6EL._SL1500_.jpg" alt="Bloopies Sweety">
        <h3>Bloopies Sweety poupée</h3>
        <p>Le compagnon parfait pour l'heure du bain</p>
        <span class="prix">24,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/81YPQZIUHnL._SL1500_.jpg" alt="Twister">
        <h3>Twister</h3>
        <p>Le jeu d'équilibre culte entre amis</p>
        <span class="prix">29,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/91uS0bsg7RL._SL1500_.jpg" alt="Lego MINDSTORMS EV3">
        <h3>Lego MINDSTORMS EV3</h3>
        <p>Construisez et programmez vos propres robots</p>
        <span class="prix">349,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

    </section>
  </main>

  <?php include 'footer.php'; ?>
  <script src="panier.js"></script>
</body>
</html>
