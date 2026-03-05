<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit;
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'browse_chop_bdd';

$message = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // On attend que le panier soit envoyé depuis client via session ou formulaire caché (à adapter)
        // Ici on suppose panier stocké en session (à adapter selon besoins)
        if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
            $message = "Votre panier est vide.";
        } else {
            $userId = $_SESSION['user']['id'];
            $stmt = $pdo->prepare("INSERT INTO Commandes (Utilisateur, date_commande, produit, quantité, Statut) VALUES (?, CURDATE(), ?, ?, 'En attente')");

            foreach ($_SESSION['panier'] as $item) {
                // $item doit contenir 'id' et 'quantite' (à adapter selon ta structure)
                $stmt->execute([$userId, $item['id'], $item['quantite']]);
            }

            // Vider ou reset panier
            unset($_SESSION['panier']);
            $message = "Votre commande a bien été enregistrée.";
        }
    }
} catch (PDOException $e) {
    $message = "Erreur base de données : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Validation commande - Msaouli Store</title>
</head>
<body>
    <h1>Confirmation commande</h1>
    <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <button type="submit">Valider la commande</button>
    </form>
    <a href="panier.php">Retour au panier</a>
</body>
</html>
