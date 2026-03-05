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
    <h2>🪑 Meubles</h2>
    <section class="produits">

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/71%2BZN%2BZ12aL._SL1500_.jpg" alt="Cadre de lit Coavas">
        <h3>Cadre de lit Coavas</h3>
        <p>Esthétique et solide, pour adultes ou enfants</p>
        <span class="prix">129,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/51mZaxtAhkL.jpg" alt="Bureau baroque">
        <h3>Bureau baroque</h3>
        <p>Créé à partir d'un bois noble avec les techniques du XVIIIe siècle</p>
        <span class="prix">249,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

      <article class="produit">
        <img src="https://images-na.ssl-images-amazon.com/images/I/51Yfik%2BisiL.jpg" alt="Bibliothèque présidentielle">
        <h3>Bibliothèque présidentielle</h3>
        <p>Une réplique parfaite de la bibliothèque dont tout le monde rêve</p>
        <span class="prix">399,99 €</span>
        <button class="btn-commander">Ajouter au panier</button>
      </article>

    </section>
  </main>

  <?php include 'footer.php'; ?>
  <script src="panier.js"></script>
</body>
</html>
