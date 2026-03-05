// ========== GESTION DU PANIER ==========

// Récupérer le panier depuis le localStorage
function getPanier() {
  return JSON.parse(localStorage.getItem('panier')) || [];
}

// Sauvegarder le panier dans le localStorage
function savePanier(panier) {
  localStorage.setItem('panier', JSON.stringify(panier));
}

function parsePrix(value) {
  if (typeof value === 'number') return value;
  if (typeof value === 'string') {
    const cleaned = value.replace(/[^\d,.-]/g, '').replace(',', '.');
    const parsed = parseFloat(cleaned);
    return isNaN(parsed) ? 0 : parsed;
  }
  return 0;
}

// ========== AJOUT AU PANIER DEPUIS PAGE PRODUITS ==========
function attachAddToCartEvents() {
  // Sélectionne tous les boutons "Ajouter au panier"
  document.querySelectorAll('.produit .btn-commander').forEach(btn => {
    if (btn.dataset.listener === 'true') return;
    btn.dataset.listener = 'true';
    btn.addEventListener('click', function() {
      const produitEl = btn.closest('.produit');
      if (!produitEl) return;

      const titre = produitEl.querySelector('h3')?.textContent?.trim() || "Produit";
      const prix = produitEl.querySelector('.prix')?.textContent?.trim() || "0.00";
      const image = produitEl.querySelector('img')?.src || "";
      const description = produitEl.querySelector('.description, p')?.textContent?.trim() || "";
      const categorie = document.querySelector('main h2') ? document.querySelector('main h2').textContent.trim() : "";

      const produit = {
        titre: titre,
        prix: prix,
        image: image,
        description: description,
        categorie: categorie
      };

      let panier = getPanier();
      panier.push(produit);
      savePanier(panier);
      alert(`${titre} ajouté au panier !`);
    });
  });
}

// ========== AFFICHAGE DU PANIER (PAGE PANIER) ==========

function afficherPanier() {
  const panierListe = document.querySelector('.panier-liste');
  if (!panierListe) return;
  panierListe.innerHTML = '';

  const panier = getPanier();
  let total = 0;

  panier.forEach(function(item, index) {
    const article = document.createElement('div');
    article.classList.add('panier-item');
    article.innerHTML = `
      <img src="${item.image}" alt="${item.titre}" style="width:60px; height:auto;">
      <div class="panier-info">
        <h3>${item.titre}</h3>
        <p>Catégorie : ${item.categorie}</p>
        <p>Prix : ${item.prix}</p>
        <button class="btn-supp" data-index="${index}">Supprimer</button>
      </div>
    `;
    panierListe.appendChild(article);

    total += parsePrix(item.prix);
  });

  // Affiche le total dans l'élément prévu
  const totalElem = document.querySelector('.panier-total h2, #total');
  if (totalElem) totalElem.textContent = 'Total : ' + total.toFixed(2) + ' €';
}

// ========== SUPPRESSION D'UN PRODUIT DU PANIER ==========
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('btn-supp')) {
    const index = e.target.getAttribute('data-index');
    const panier = getPanier();
    panier.splice(index, 1);
    savePanier(panier);
    afficherPanier();
  }
});

// ========== INITIALISATION SUR CHAQUE PAGE ==========
document.addEventListener('DOMContentLoaded', function() {
  attachAddToCartEvents(); // Activation des boutons sur page produits
  afficherPanier(); // Affichage automatique sur page panier si présent
});

// ========== PASSAGE DE COMMANDE (OPTIONNEL) ==========
// À activer si besoin avec une page commande.php :
document.addEventListener('DOMContentLoaded', function() {
  const btnCommander = document.getElementById('btnCommander');
  const messageP = document.getElementById('message');

  if (!btnCommander) return;

  btnCommander.addEventListener('click', function(e) {
    e.preventDefault();
    const panier = getPanier();

    if (panier.length === 0) {
      messageP.style.color = 'red';
      messageP.textContent = 'Votre panier est vide.';
      return;
    }

    const data = {
      panier: panier.map(item => ({
        produit: item.titre || 0, // Utilise le titre si pas d'ID
        quantite: item.quantite || 1
      }))
    };

    fetch('commande.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        messageP.style.color = 'red';
        messageP.textContent = data.error;
      } else if (data.success) {
        messageP.style.color = 'green';
        messageP.textContent = data.success;
        savePanier([]);
        afficherPanier();
      }
    })
    .catch(() => {
      messageP.style.color = 'red';
      messageP.textContent = 'Erreur réseau ou serveur.';
    });
  });
});
