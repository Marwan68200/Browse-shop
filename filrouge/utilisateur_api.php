<?php
// En-têtes pour API JSON
header('Content-Type: application/json');

// Connexion BDD
include 'identification.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lecture du corps POST en JSON
    $data = json_decode(file_get_contents("php://input"), true);

    // Vérifie champs requis
    if (
        isset($data['Nom']) && !empty($data['Nom']) &&
        isset($data['mail']) && filter_var($data['mail'], FILTER_VALIDATE_EMAIL) &&
        isset($data['mod_de_passe']) && !empty($data['mod_de_passe'])
    ) {
        // Hash du mot de passe
        $hash = password_hash($data['mod_de_passe'], PASSWORD_DEFAULT);

        // Préparation requête
        $stmt = $pdo->prepare("INSERT INTO Utilisateurs (Nom, mail, mod_de_passe) VALUES (:nom, :mail, :mdp)");
        $stmt->execute([
            ':nom' => $data['Nom'],
            ':mail' => $data['mail'],
            ':mdp' => $hash
        ]);

        echo json_encode(['success' => true, 'message' => "Utilisateur enregistré avec succès."]);
    } else {
        echo json_encode(['success' => false, 'message' => "Champs manquants ou invalides."]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Erreur BDD: " . $e->getMessage()]);
}
?>
