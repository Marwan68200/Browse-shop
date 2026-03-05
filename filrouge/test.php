<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include 'identification.php';

$message = "";

$is_admin = (isset($_SESSION['user']) && $_SESSION['user']['is_admin']);
$user_id = $_SESSION['user']['id'] ?? null;
$user_nom = $_SESSION['user']['nom'] ?? null;
$user_email = null;

if ($user_id) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmtUserMail = $pdo->prepare("SELECT mail FROM Utilisateurs WHERE ID = ?");
        $stmtUserMail->execute([$user_id]);
        $user_email = $stmtUserMail->fetchColumn();
    } catch (PDOException $e) {
        die("Erreur base de données : " . $e->getMessage());
    }
} else {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur base de données : " . $e->getMessage());
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset']) && $is_admin) {
        $sqlFile = __DIR__ . '/structure.sql';
        $sql = file_get_contents($sqlFile);
        try {
            $pdo->exec($sql);

            $pdo->exec("DELETE FROM Utilisateurs");
            $utilisateurs = [
                [
                    "Nom" => "SAOULI",
                    "mail" => "marwansaouli1@gmail.com",
                    "mod_de_passe" => password_hash("Pleinciel68+", PASSWORD_DEFAULT)
                ],
                [
                    "Nom" => "Jean Dupont",
                    "mail" => "jean.dupont@email.com",
                    "mod_de_passe" => password_hash("Pleinciel68+", PASSWORD_DEFAULT)
                ],
                [
                    "Nom" => "Marie Martin",
                    "mail" => "marie.martin@email.com",
                    "mod_de_passe" => password_hash("Pleinciel68+", PASSWORD_DEFAULT)
                ],
                [
                    "Nom" => "Pierre Lefebvre",
                    "mail" => "pierre.lefebvre@email.com",
                    "mod_de_passe" => password_hash("Pleinciel68+", PASSWORD_DEFAULT)
                ],
                [
                    "Nom" => "Sophie Bernard",
                    "mail" => "sophie.bernard@email.com",
                    "mod_de_passe" => password_hash("Pleinciel68+", PASSWORD_DEFAULT)
                ]
            ];
            $stmtUser = $pdo->prepare("INSERT INTO Utilisateurs (Nom, mail, mod_de_passe) VALUES (?, ?, ?)");
            foreach ($utilisateurs as $user) {
                $stmtUser->execute([$user["Nom"], $user["mail"], $user["mod_de_passe"]]);
            }

            $stmtComment = $pdo->prepare("INSERT INTO Commentaires (Nom, Email, Commentaire, UtilisateurID) VALUES (?, ?, ?, ?)");
            $stmtComment->execute(["SAOULI", "marwansaouli1@gmail.com", "Bienvenue sur Msaouli Store!", 1]);

            $message = "Base réinitialisée avec succès.";
        } catch (Exception $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } elseif (isset($_POST['clear']) && $is_admin) {
        try {
            $tables = ['Produit_Tag', 'Tag', 'Commandes', 'Produits', 'Catégories', 'Commentaires', 'Utilisateurs'];
            foreach ($tables as $table) {
                $pdo->exec("DELETE FROM `$table`");
            }
            $message = "Base vidée avec succès.";
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } elseif (isset($_POST['commentaire']) && $user_id && $user_email) {
        try {
            $commentaire = trim($_POST['commentaire']);
            if (!empty($commentaire)) {
                $stmt = $pdo->prepare("INSERT INTO Commentaires (Nom, Email, Commentaire, UtilisateurID, Date_ajout) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$user_nom, $user_email, $commentaire, $user_id]);
                $message = "Commentaire ajouté avec succès !";
            }
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout du commentaire : " . $e->getMessage();
        }
    }
}

$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 1 ? (int) $_GET['page'] : 1;

if ($page == 1) {
    try {
        $stmt = $pdo->query("SELECT ID as id, Nom as nom, Description as description, nbrProduits FROM Catégories");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($categories)) {
            $errorCat = "Aucune catégorie disponible.";
        }
    } catch (PDOException $e) {
        $categories = [];
        $errorCat = "Erreur base de données catégories : " . $e->getMessage();
    }
} else {
    $commentsPerPage = 2;
    $currentCommentPage = $page - 1;
    $offset = ($currentCommentPage - 1) * $commentsPerPage;

    $stmtTotal = $pdo->query("SELECT COUNT(*) FROM Commentaires");
    $totalComments = $stmtTotal->fetchColumn();
    $totalCommentPages = ceil($totalComments / $commentsPerPage);

    $stmtComments = $pdo->prepare("SELECT * FROM Commentaires ORDER BY Date_ajout DESC LIMIT :offset, :limit");
    $stmtComments->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmtComments->bindValue(':limit', $commentsPerPage, PDO::PARAM_INT);
    $stmtComments->execute();
    $comments = $stmtComments->fetchAll(PDO::FETCH_ASSOC);

    $prevCommentPage = $currentCommentPage > 1 ? $currentCommentPage - 1 : null;
    $nextCommentPage = $currentCommentPage < $totalCommentPages ? $currentCommentPage + 1 : null;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Msaouli Store - Boutique et Commentaires</title>
<link rel="icon" href="LOGO.png" type="image/x-icon" />
<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="style 2.css" />
<link rel="stylesheet" href="style 3.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
<?php include 'header.php'; ?>

<?php if ($is_admin): ?>
<form method="POST" style="text-align:center; margin:15px;">
    <button type="submit" name="clear" class="btn-commander" style="margin-right:10px;">Vider la base</button>
    <button type="submit" name="reset" class="btn-commander">Réinitialiser la base</button>
</form>
<?php endif; ?>

<?php if ($message): ?>
<p style="text-align:center; color:green; font-weight:bold;">
    <?= htmlspecialchars($message) ?>
</p>
<?php endif; ?>

<div style="text-align:center; margin:20px;">
<?php if ($page == 1): ?>
    <a href="?page=2" class="btn-commander">Voir commentaires</a>
<?php else: ?>
    <a href="?page=1" class="btn-commander">Voir catégories</a>
<?php endif; ?>
</div>

<?php if ($page == 1): ?>
    <section class="accueil" style="text-align:center; margin-bottom: 30px;">
        <h1>Bienvenue !</h1>
        <h2>Msaouli store est votre boutique en ligne où vous trouverez tout ce dont vous avez besoin : jeux vidéo,
        accessoires, gadgets et bien plus encore.</h2>
    </section>
    <section id="pageTitle" class="page-title">Nos Catégories</section>
    <div id="categoriesContainer" class="categories">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
                <div class="category-item" data-id="<?= htmlspecialchars($cat['id']) ?>">
                    <h3><?= htmlspecialchars($cat['nom']) ?></h3>
                    <p><?= htmlspecialchars($cat['description'] ?? '') ?></p>
                    <p><strong>Nombre de produits :</strong> <?= htmlspecialchars($cat['nbrProduits']) ?></p>
                    <button class="btn-commander show-products" data-id="<?= htmlspecialchars($cat['id']) ?>" data-nom="<?= htmlspecialchars($cat['nom']) ?>">Voir produits</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; color:red;">
                <?= $errorCat ?? "Aucune catégorie disponible." ?>
            </p>
        <?php endif; ?>
    </div>
    <section id="produitsContainer" class="produits-container"></section>
    <button id="backBtn" class="btn-commander" style="display:none; margin: 20px auto;">Retour</button>
<?php else: ?>
    <section style="width:80%; max-width:700px; margin: 0 auto 50px auto;">
        <h2>Commentaires des clients</h2>
        <?php if ($user_id && $user_email): ?>
        <form id="commentForm" method="POST" style="margin-bottom: 30px;">
            <label>Votre commentaire :<br />
                <textarea name="commentaire" required rows="5" style="width:100%; max-width: 100%;"></textarea>
            </label><br /><br />
            <button type="submit" class="btn-commander">Envoyer</button>
        </form>
        <?php else: ?>
            <p style="color:crimson; text-align: center;">Connectez-vous pour laisser un commentaire !</p>
        <?php endif; ?>
        <?php if (!empty($comments)): ?>
        <div id="comments-list">
            <?php foreach ($comments as $comment): ?>
            <div class="comment" style="border-bottom:1px solid #ccc; margin-bottom: 15px; padding-bottom:10px;">
                <h4><?= htmlspecialchars($comment['Nom']) ?> &lt;<?= htmlspecialchars($comment['Email']) ?>&gt;</h4>
                <p><?= nl2br(htmlspecialchars($comment['Commentaire'])) ?></p>
                <small>Posté le <?= $comment['Date_ajout'] ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (isset($totalCommentPages) && $totalCommentPages > 1): ?>
        <div id="pagination-controls" style="text-align:center; margin-top:20px;">
            <?php if ($prevCommentPage): ?>
            <a href="?page=<?= $prevCommentPage + 1 ?>" class="btn-commander" style="margin-right:10px;">←</a>
            <?php endif; ?>
            <span style="margin:0 15px; font-weight:bold;">Page <?= $currentCommentPage ?> / <?= $totalCommentPages ?></span>
            <?php if ($nextCommentPage): ?>
            <a href="?page=<?= $nextCommentPage + 1 ?>" class="btn-commander">→</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php else: ?>
            <p>Aucun commentaire pour le moment.</p>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>

<script src="script.js"></script>
<script src="commentaire.js"></script>

<br><br><br><br><br>

</body>
</html>
