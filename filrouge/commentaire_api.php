<?php
header('Content-Type: application/json');

include 'identification.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents("php://input"), true);

    // Validation des données reçues
    if (
        isset($data['Nom']) && !empty($data['Nom']) &&
        isset($data['Email']) && filter_var($data['Email'], FILTER_VALIDATE_EMAIL) &&
        isset($data['Commentaire']) && !empty($data['Commentaire'])
    ) {
        $stmt = $pdo->prepare("INSERT INTO Commentaires (Nom, Email, Commentaire, UtilisateurID) VALUES (:nom, :email, :comment, :uid)");
        $stmt->execute([
            ':nom' => $data['Nom'],
            ':email' => $data['Email'],
            ':comment' => $data['Commentaire'],
            ':uid' => !empty($data['UtilisateurID']) ? $data['UtilisateurID'] : null
        ]);
        echo json_encode(['success' => true, 'message' => "Commentaire enregistré avec succès."]);
    } else {
        echo json_encode(['success' => false, 'message' => "Champs manquants ou invalides."]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Erreur BDD: " . $e->getMessage()]);
}
?>
