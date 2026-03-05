<script>
document.addEventListener("DOMContentLoaded", () => {
  const categories = <?= json_encode($categories) ?>;
  const categoriesById = {};
  categories.forEach(cat => { categoriesById[cat.id] = cat; });

  const modal = document.getElementById("modalCategorie");

  function escapeHTML(str) {
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function showCategory(cat) {
    modal.innerHTML = `
      <button id="closeModal" aria-label="Fermer">Fermer</button>
      <h3>${escapeHTML(cat.nom)}</h3>
      <p>${escapeHTML(cat.description)}</p>
      <p><strong>Nombre de produits :</strong> ${escapeHTML(String(cat.nbrProduits))}</p>
    `;
    modal.style.display = "block";
    modal.scrollIntoView({ behavior: "smooth", block: "start" });

    document.getElementById("closeModal").addEventListener("click", () => {
      modal.style.display = "none";
    });
  }

  document.querySelectorAll(".produit").forEach(prod => {
    prod.addEventListener("click", () => {
      const catId = prod.getAttribute("data-categorie");
      if (catId && categoriesById[catId]) {
        showCategory(categoriesById[catId]);
      }
    });
  });
});
</script>