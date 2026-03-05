<?php
session_start();
header('Content-Type: application/json');
include 'identification.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit;
}

$user_id = $_SESSION['user']['id'] ?? null;
$user_nom = $_SESSION['user']['nom'] ?? null;
if (!$user_id || !$user_nom) {
    echo json_encode(['success' => false, 'message' => 'Informations utilisateur manquantes']);
    exit;
}

$commentaire = trim($_POST['commentaire'] ?? '');
if (empty($commentaire)) {
    echo json_encode(['success' => false, 'message' => 'Le commentaire ne peut pas être vide']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmtUserMail = $pdo->prepare("SELECT mail FROM Utilisateurs WHERE ID = ?");
    $stmtUserMail->execute([$user_id]);
    $user_email = $stmtUserMail->fetchColumn();

    if (!$user_email) {
        echo json_encode(['success' => false, 'message' => 'Email utilisateur non trouvé']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO Commentaires (Nom, Email, Commentaire, UtilisateurID) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_nom, $user_email, $commentaire, $user_id]);

    $date_ajout = date('Y-m-d H:i:s');

    echo json_encode([
        'success' => true,
        'nom' => htmlspecialchars($user_nom),
        'email' => htmlspecialchars($user_email),
        'commentaire' => htmlspecialchars($commentaire),
        'date_ajout' => $date_ajout
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()]);
}
