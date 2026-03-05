<?php
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: connexion.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Msaouli Store - Panier</title>
    <link rel="icon" href="LOGO.png" type="image/x-icon" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="style 2.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="panier-section">
            <h1>Votre panier</h1>
            <div class="panier-zone">
                <section class="panier-liste"></section>
                <aside class="panier-total">
                    <h2>Total : <span id="total">0.00</span> €</h2>
                    <form method="POST" action="commande.php" id="formCommande">
                        <button type="submit" class="btn-commander" id="btnCommander">Passer la commande</button>
                    </form>
                    <p id="message"></p>
                </aside>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <script src="panier.js"></script>
</body>
</html>
