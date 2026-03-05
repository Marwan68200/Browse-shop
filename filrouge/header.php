<?php
$categories_json = file_get_contents("https://filrouge.uha4point0.fr/V2/browseShop/categories");
$produits_json = file_get_contents("https://filrouge.uha4point0.fr/V2/browseShop/produits");

$categories = json_decode($categories_json, true);
$produits = json_decode($produits_json, true);
?>
  <div class="nav_c">
    <header class="navbar">
      <div class="logo">
        <a href="test.php">
          <img src="LOGO.png" alt="Logo M🛍️S-Store">
        </a>
      </div>

      <nav class="menu">
        <a href="test.php">Accueil</a>
        <a href="connexion.php">Se connecter</a>
      </nav>

  <form id="searchForm" method="GET" action="">
    <div class="search-bar">
      <input type="search" id="searchBar" name="recherche" placeholder="Rechercher un produit..." autocomplete="off">
      <button type="submit">🔍</button>
    </div>
    <ul id="suggestions"></ul>
  </form>


      <div class="panier">
        <a href="panier.php"><img src="OIP2.jpeg" alt="Panier"></a>
      </div>
    </header>
  </div>

<div class="bar2">
  <h2>Catégories :</h2> 
  <nav class="menu2">
    <a href="Jeux vidéos.php">Jeux vidéos</a>
    <a href="Jeux et Jouets.php">Jeux et Jouets</a>
    <a href="Meubles.php">Meubles</a>
    <a href="Sports et loisirs.php">Sports et Loisirs</a>
    <a href="Auto et Moto.php">Auto et Moto</a>
  </nav>
</div>

<a href="#top" class="back-to-top">⬆ Haut</a>

<script>
const categories = <?php echo json_encode($categories, JSON_UNESCAPED_UNICODE); ?>;
const searchBar = document.getElementById("searchBar");
const suggestions = document.getElementById("suggestions");
const searchForm = document.getElementById("searchForm");

const categoryPages = {
  "jeux videos": "Jeux vidéos.php",
  "jeux et jouets": "Jeux et Jouets.php",
  "meubles": "Meubles.php",
  "sports et loisirs": "Sports et loisirs.php",
  "auto et moto": "Auto et Moto.php"
};

function normalizeText(value) {
  return (value || "")
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .trim();
}

function findTargetPage(inputValue) {
  const normalizedInput = normalizeText(inputValue);
  if (!normalizedInput) return null;

  if (categoryPages[normalizedInput]) {
    return categoryPages[normalizedInput];
  }

  const matchedCategory = categories.find(cat =>
    normalizeText(cat.nom) === normalizedInput
  );

  if (matchedCategory) {
    return categoryPages[normalizeText(matchedCategory.nom)] || null;
  }

  return null;
}

// Suggestions automatiques
searchBar.addEventListener("input", () => {
  const query = normalizeText(searchBar.value);
  suggestions.innerHTML = "";

  if (query.length === 0) return;

  const filtered = categories.filter(cat =>
    normalizeText(cat.nom).includes(query)
  );

  filtered.forEach(cat => {
    const li = document.createElement("li");
    li.textContent = cat.nom;
    li.classList.add("suggestion-item");

    li.addEventListener("click", () => {
      searchBar.value = cat.nom;
      suggestions.innerHTML = "";
      const target = findTargetPage(cat.nom);
      if (target) {
        window.location.href = target;
      }
    });

    suggestions.appendChild(li);
  });
});

// Gestion de la soumission du formulaire
searchForm.addEventListener("submit", (e) => {
  e.preventDefault();

  const input = searchBar.value.trim();
  if (!input) return;

  const targetPage = findTargetPage(input);
  if (targetPage) {
    window.location.href = targetPage;
  } else {
    alert("Aucune catégorie trouvée.");
  }
});

</script>
