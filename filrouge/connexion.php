<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'browse_chop_bdd';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $message = '';
    $inscription_message = '';

    // Traitement Inscription
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'inscription') {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if (empty($nom) || empty($email) || empty($password) || empty($password_confirm)) {
            $inscription_message = "Veuillez remplir tous les champs.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $inscription_message = "Email invalide.";
        } elseif ($password !== $password_confirm) {
            $inscription_message = "Les mots de passe ne correspondent pas.";
        } else {
            $checkUser = $pdo->prepare("SELECT * FROM Utilisateurs WHERE mail = ?");
            $checkUser->execute([$email]);
            if ($checkUser->fetch()) {
                $inscription_message = "Un utilisateur avec cet email existe déjà.";
            } else {
                $mdp_hash = password_hash($password, PASSWORD_DEFAULT);
                $insertUser = $pdo->prepare("INSERT INTO Utilisateurs (Nom, mail, mod_de_passe) VALUES (?, ?, ?)");
                $insertUser->execute([$nom, $email, $mdp_hash]);
                $inscription_message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            }
        }
    }

    // Traitement Connexion
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'connexion') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM Utilisateurs WHERE mail = ?");
        $stmt->execute([$email]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($userData && password_verify($password, $userData['mod_de_passe'])) {
            $_SESSION['user'] = [
                'id' => $userData['ID'],
                'nom' => $userData['Nom'],
                'is_admin' => (strtoupper($userData['Nom']) === 'SAOULI' && strtolower($userData['mail']) === 'marwansaouli1@gmail.com')
            ];
            $redirect_url = $_SESSION['redirect_after_login'] ?? 'test.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect_url");
            exit;
        } else {
            $message = "Identifiants invalides";
        }
    }
} catch (PDOException $e) {
    $message = "Erreur SQL : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion / Inscription - Msaouli Store</title>
    <link rel="icon" href="LOGO.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style 2.css">
    <link rel="stylesheet" href="style 4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        function showForm(formType) {
            document.getElementById('connexion-form').style.display = (formType === 'connexion') ? 'block' : 'none';
            document.getElementById('inscription-form').style.display = (formType === 'inscription') ? 'block' : 'none';
            document.getElementById('onglet-connexion').classList.toggle('active', formType === 'connexion');
            document.getElementById('onglet-inscription').classList.toggle('active', formType === 'inscription');
        }
        window.onload = function() {
            const inscriptionMessage = <?= json_encode($inscription_message) ?>;
            if (inscriptionMessage.length > 0) {
                showForm('inscription');
            } else {
                showForm('connexion');
            }
        };
    </script>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="connexion-container">
        <div class="onglet-switch">
            <a id="onglet-connexion" onclick="showForm('connexion')">Connexion</a> |
            <a id="onglet-inscription" onclick="showForm('inscription')">Inscription</a>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if (!empty($inscription_message)): ?>
            <div class="message"><?= htmlspecialchars($inscription_message) ?></div>
        <?php endif; ?>

        <form id="connexion-form" action="" method="post" autocomplete="on">
            <input type="hidden" name="form_type" value="connexion">
            <label for="email_connexion">Email :</label>
            <input type="email" id="email_connexion" name="email" placeholder="Email" required>

            <label for="password_connexion">Mot de passe :</label>
            <input type="password" id="password_connexion" name="password" placeholder="Mot de passe" required>

            <button type="submit">Se connecter</button>

            <div class="links">
                <a href="#">Mot de passe oublié ?</a> |
                <a onclick="showForm('inscription')">S'inscrire</a>
            </div>
        </form>

        <form id="inscription-form" class="hidden" action="" method="post" autocomplete="on">
            <input type="hidden" name="form_type" value="inscription">

            <label for="nom_inscription">Nom :</label>
            <input type="text" id="nom_inscription" name="nom" placeholder="Votre nom" required>

            <label for="email_inscription">Email :</label>
            <input type="email" id="email_inscription" name="email" placeholder="Email" required>

            <label for="password_inscription">Mot de passe :</label>
            <input type="password" id="password_inscription" name="password" placeholder="Mot de passe" required>

            <label for="password_confirm_inscription">Confirmer mot de passe :</label>
            <input type="password" id="password_confirm_inscription" name="password_confirm" placeholder="Confirmer mot de passe" required>

            <button type="submit">S'inscrire</button>

            <div class="links">
                <a onclick="showForm('connexion')">Se connecter</a>
            </div>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
