<?php

include 'identification.php';

// Lecture et exécution du fichier SQL pour créer la base et tables
$sqlFile = __DIR__ . '/structure.sql';
$sql = file_get_contents($sqlFile);

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec($sql);

    // Reconnexion sur la nouvelle base
    $pdo = new PDO("mysql:host=$host;dbname=browse_chop_bdd;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Import des catégories/produits depuis l'API
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "https://filrouge.uha4point0.fr/V2/browseShop/categories");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $categoriesJson = curl_exec($curl);
    $categories = $categoriesJson ? json_decode($categoriesJson, true) : [];

    curl_setopt($curl, CURLOPT_URL, "https://filrouge.uha4point0.fr/V2/browseShop/produits");
    $produitsJson = curl_exec($curl);
    $produits = $produitsJson ? json_decode($produitsJson, true) : [];
    curl_close($curl);

    // Insertion catégories
    $stmtCat = $pdo->prepare("
        INSERT INTO Catégories (ID, Nom, Description, filtreTag, nbrProduits)
        VALUES (:id, :nom, :desc, :filter, :nbr)
        ON DUPLICATE KEY UPDATE Nom=VALUES(Nom), Description=VALUES(Description), filtreTag=VALUES(filtreTag), nbrProduits=VALUES(nbrProduits)
    ");
    foreach ($categories as $cat) {
        $stmtCat->execute([
            ':id' => $cat['id'],
            ':nom' => $cat['nom'],
            ':desc' => $cat['description'],
            ':filter' => $cat['filtreTag'],
            ':nbr' => $cat['nbrProduits'],
        ]);
    }

    // Insertion produits et tags
    $stmtProd = $pdo->prepare("
        INSERT INTO Produits (ID, Nom, Description, Catégorie, URL)
        VALUES (:id, :nom, :desc, :categorie, :url)
        ON DUPLICATE KEY UPDATE Nom=VALUES(Nom), Description=VALUES(Description), Catégorie=VALUES(Catégorie), URL=VALUES(URL)
    ");
    $stmtTag = $pdo->prepare("INSERT IGNORE INTO Tag (Nom) VALUES (:nom)");
    $stmtLink = $pdo->prepare("
        INSERT IGNORE INTO Produit_Tag (ProduitID, TagID)
        VALUES (:prodid, :tagid)
    ");

    foreach ($produits as $prod) {
        $stmtProd->execute([
            ':id' => $prod['id'],
            ':nom' => $prod['nom'],
            ':desc' => $prod['description'],
            ':categorie' => $prod['categorie'],
            ':url' => $prod['URL']
        ]);
        if (is_array($prod['tag'])) {
            foreach ($prod['tag'] as $tagNom) {
                $stmtTag->execute([':nom' => $tagNom]);
                $res = $pdo->prepare("SELECT ID FROM Tag WHERE Nom = :nom LIMIT 1");
                $res->execute([':nom' => $tagNom]);
                $tagId = $res->fetchColumn();
                if ($tagId) {
                    $stmtLink->execute([':prodid' => $prod['id'], ':tagid' => $tagId]);
                }
            }
        } elseif (!empty($prod['tag'])) {
            $stmtTag->execute([':nom' => $prod['tag']]);
            $res = $pdo->prepare("SELECT ID FROM Tag WHERE Nom = :nom LIMIT 1");
            $res->execute([':nom' => $prod['tag']]);
            $tagId = $res->fetchColumn();
            if ($tagId) {
                $stmtLink->execute([':prodid' => $prod['id'], ':tagid' => $tagId]);
            }
        }
    }

    // Utilisateurs initiaux (avec mot de passe hashé)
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
    $stmtUser = $pdo->prepare("INSERT INTO Utilisateurs (Nom, mail, mod_de_passe) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE Nom=VALUES(Nom), mod_de_passe=VALUES(mod_de_passe)");
    foreach ($utilisateurs as $user) {
        $stmtUser->execute([$user["Nom"], $user["mail"], $user["mod_de_passe"]]);
    }

    // Insertion commentaire de bienvenue
    $stmtComment = $pdo->prepare("INSERT INTO Commentaires (Nom, Email, Commentaire, UtilisateurID) VALUES (?, ?, ?, ?)");
    $stmtComment->execute(["SAOULI", "marwansaouli1@gmail.com", "Bienvenue sur Msaouli Store!", 1]);

    echo "Base structure.sql exécutée, catégories/produits importés et utilisateurs+commentaires insérés !";
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
