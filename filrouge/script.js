// Configuration : indique le nom exact du fichier PHP à appeler
const PRODUITS_ENDPOINT = 'produit_api.php';

// Sécurisation du texte HTML (anti XSS)
function escapeHTML(text) {
    if (!text) return "";
    return text.replace(/[&<>"']/g, m => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[m]);
}

// Ajout au panier sur tous les boutons .btn-commander
function attachAddToCartEvents() {
    document.querySelectorAll('.btn-commander').forEach(btn => {
        if (btn.dataset.listener === "true") return;
        btn.dataset.listener = "true";
        btn.addEventListener('click', function() {
            // Ne pas ajouter au panier si c'est un bouton 'Voir produits' ou 'Voir sur Amazon'
            if (btn.classList.contains('show-products') || btn.textContent.trim().toLowerCase().includes('amazon')) return;

            const produitEl = btn.closest('.produit, .produit-panier, article');
            if (!produitEl) return;

            const titre = produitEl.querySelector('h3')?.textContent?.trim() || "Produit";
            let prixTexte = produitEl.querySelector('.prix, .panier-prix, p.prix, span.prix')?.textContent || "19.99";
            let prix = parseFloat(prixTexte.replace(/[^\d.,]/g, '').replace(',', '.')) || 19.99;
            let image = produitEl.querySelector('img')?.src || '';
            let description = produitEl.querySelector('p.description, .description')?.textContent?.trim() || '';

            const produit = { titre, prix, image, description };

            let panier = JSON.parse(localStorage.getItem('panier')) || [];
            panier.push(produit);
            localStorage.setItem('panier', JSON.stringify(panier));
            alert(`${titre} ajouté au panier !`);
        });
    });
}

// Affichage du panier dans panier.php
function afficherPanier() {
    const panierListe = document.querySelector('.panier-liste');
    const totalSpan = document.getElementById('total');
    const btnCommander = document.getElementById('btnCommander');
    const messageEl = document.getElementById('message');
    if (!panierListe || !totalSpan || !btnCommander) return;

    const panier = JSON.parse(localStorage.getItem('panier')) || [];
    panierListe.innerHTML = '';

    if (panier.length === 0) {
        panierListe.innerHTML = '<p>Votre panier est vide.</p>';
        totalSpan.textContent = '0.00';
        btnCommander.disabled = true;
        return;
    }
    btnCommander.disabled = false;

    let total = 0;
    panier.forEach((produit, index) => {
        const prix = parseFloat(produit.prix) || 0;
        total += prix;

        const produitDiv = document.createElement('div');
        produitDiv.classList.add('produit-panier');
        produitDiv.innerHTML = `
            <img src="${produit.image || 'placeholder.png'}" alt="${escapeHTML(produit.titre)}" />
            <div class="details">
                <h3>${escapeHTML(produit.titre)}</h3>
                <p>Prix : ${prix.toFixed(2)} €</p>
                <button class="btn-supprimer" data-index="${index}">Supprimer</button>
            </div>
        `;
        panierListe.appendChild(produitDiv);
    });

    totalSpan.textContent = total.toFixed(2);

    panierListe.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', () => {
            supprimerProduit(btn.dataset.index);
        });
    });
    if (messageEl) { messageEl.textContent = ''; }
}

// Suppression d’un produit du panier
function supprimerProduit(index) {
    let panier = JSON.parse(localStorage.getItem('panier')) || [];
    if (index >= 0 && index < panier.length) {
        panier.splice(index, 1);
        localStorage.setItem('panier', JSON.stringify(panier));
        afficherPanier();
    }
}

// Vider le panier
function viderPanier() {
    localStorage.removeItem('panier');
    afficherPanier();
}

// Passage de commande
function commanderPanier() {
    const btnCommander = document.getElementById('btnCommander');
    const messageEl = document.getElementById('message');
    if (!btnCommander) return;
    btnCommander.addEventListener('click', () => {
        const panier = JSON.parse(localStorage.getItem('panier')) || [];
        if (panier.length === 0) {
            if (messageEl) { messageEl.textContent = 'Votre panier est vide, impossible de passer la commande.'; }
            return;
        }
        viderPanier();
        if (messageEl) { messageEl.textContent = 'Merci pour votre commande !'; }
        btnCommander.disabled = true;
    });
}

// Affichage des produits d'une catégorie lorsque l'on appuie sur "Voir produits"
function attachShowProductsEvent() {
    const categoriesContainer = document.getElementById('categoriesContainer');
    const produitsContainer = document.getElementById('produitsContainer');
    const backBtn = document.getElementById('backBtn');
    const pageTitle = document.getElementById('pageTitle');

    if (!categoriesContainer || !produitsContainer || !backBtn) return;

    function resetHomeState() {
        categoriesContainer.style.display = '';
        produitsContainer.innerHTML = '';
        backBtn.style.display = 'none';
        if (pageTitle) pageTitle.style.display = '';
    }

    document.querySelectorAll('.show-products').forEach(btn => {
        btn.addEventListener('click', function() {
            const catId = btn.getAttribute('data-id');
            categoriesContainer.style.display = 'none';
            backBtn.style.display = 'block';
            if (pageTitle) pageTitle.style.display = 'none';
            produitsContainer.innerHTML = '<p>Chargement des produits...</p>';

            // Appel AJAX pour charger les produits dynamiquement
            fetch(`${PRODUITS_ENDPOINT}?cat_id=${catId}`)
                .then(resp => {
                    if (!resp.ok) throw new Error('Fichier produit PHP introuvable');
                    return resp.text();
                })
                .then(html => {
                    produitsContainer.innerHTML = html;
                    attachAddToCartEvents(); // Recharge les events sur les nouveaux boutons
                })
                .catch(() => {
                    produitsContainer.innerHTML = '<p>Erreur de chargement des produits. Vérifie le nom du fichier PHP !</p>';
                });
        });
    });

    // Bouton retour pour afficher les catégories
    backBtn.addEventListener('click', resetHomeState);

    // Quand on revient via le bouton navigateur (bfcache), on force l'état d'accueil.
    window.addEventListener('pageshow', resetHomeState);
}

// Initialisation générale (sur toutes pages)
document.addEventListener('DOMContentLoaded', () => {
    attachAddToCartEvents();
    attachShowProductsEvent();
    if (document.querySelector('.panier-liste') && document.getElementById('btnCommander')) {
        afficherPanier();
        commanderPanier();
    }
});
