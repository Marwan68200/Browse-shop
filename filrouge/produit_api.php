<?php
header('Content-Type: text/html; charset=UTF-8');
$catId = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : null;

// Récupération des produits depuis l’API distante
$json = @file_get_contents('https://filrouge.uha4point0.fr/V2/browseShop/produits');
$produits = $json ? json_decode($json, true) : [];

if ($catId) {
    $produits = array_filter($produits, fn($prod) => isset($prod['categorie']) && $prod['categorie'] == $catId);
}

if (empty($produits)) {
    echo '<p>Aucun produit trouvé pour cette catégorie.</p>';
    exit;
}

foreach ($produits as $prod) {
    echo '<article class="produit">';
    echo '<h3>' . htmlspecialchars($prod['nom']) . '</h3>';
    echo '<img src="' . htmlspecialchars($prod['image']) . '" width="120" />';
    echo '<p class="description">' . htmlspecialchars($prod['description'] ?? '') . '</p>';
    echo '<a href="' . htmlspecialchars($prod['URL']) . '" class="btn-commander" target="_blank" style="display:inline-block;margin-bottom:7px;">Voir sur Amazon</a>';
    echo '<button class="btn-commander">Ajouter au panier</button>';
    echo '</article>';
}
?>
