document.getElementById('btn-passer-commande').addEventListener('click', function () {
    const panier = JSON.parse(localStorage.getItem('panier')) || [];
    if (panier.length === 0) {
        alert("Votre panier est vide.");
        return;
    }
    fetch('enregistrer_commande.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ produits: panier })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert("Commande enregistrée avec succès !");
            localStorage.removeItem('panier'); // Vide le panier après commande
            window.location.href = "confirmation.php"; // Redirection optionnelle
        } else {
            alert("Erreur : " + data.message);
        }
    }).catch(() => alert("Erreur lors de l'enregistrement de la commande."));
});
