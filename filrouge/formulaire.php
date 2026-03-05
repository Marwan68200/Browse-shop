<?php
// Connexion à la base de données
include 'identification.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la BDD : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Vérification des champs obligatoires
    if (empty($nom) || empty($email) || empty($password) || empty($password_confirm)) {
        echo "Tous les champs sont obligatoires.";
        exit;
    }

    // Vérification correspondance des mots de passe
    if ($password !== $password_confirm) {
        echo "Les mots de passe ne correspondent pas.";
        exit;
    }

    // Vérification format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Format d'email invalide.";
        exit;
    }

    // Vérification unicité de l'email
    $stmt = $pdo->prepare("SELECT ID FROM Utilisateurs WHERE mail = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "Cette adresse email est déjà utilisée.";
        exit;
    }

    // Hashage du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertion dans la table Utilisateurs
    $stmt = $pdo->prepare("INSERT INTO Utilisateurs (Nom, mail, mod_de_passe) VALUES (?, ?, ?)");
    $result = $stmt->execute([$nom, $email, $password_hash]);

    if ($result) {
        echo "Inscription réussie. Vous pouvez maintenant vous connecter.";
    } else {
        echo "Erreur lors de l'inscription.";
    }
}
?>
