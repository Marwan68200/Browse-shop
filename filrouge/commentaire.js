document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('commentForm');
  const commentsList = document.getElementById('comments-list');
  const controls = document.getElementById('pagination-controls');
  let currentPage = 1;
  const perPage = 2;

  // Fonction pour paginer l'affichage des commentaires
  function showPage(page) {
    currentPage = page;
    const comments = Array.from(commentsList.querySelectorAll('.comment'));
    const totalComments = comments.length;
    const totalPages = Math.ceil(totalComments / perPage);
    comments.forEach((comment, i) => {
      comment.style.display = (i >= (page - 1) * perPage && i < page * perPage) ? 'block' : 'none';
    });
    renderControls(totalPages);
  }

  // Fonction pour afficher les boutons de navigation de pagination
  function renderControls(totalPages) {
    controls.innerHTML = '';
    if (totalPages <= 1) return;

    const prevBtn = document.createElement('button');
    prevBtn.textContent = '←';
    prevBtn.disabled = currentPage === 1;
    prevBtn.className = 'btn-commander';
    prevBtn.onclick = () => showPage(currentPage - 1);
    controls.appendChild(prevBtn);

    const pageNum = document.createElement('span');
    pageNum.textContent = ` Page ${currentPage} / ${totalPages} `;
    controls.appendChild(pageNum);

    const nextBtn = document.createElement('button');
    nextBtn.textContent = '→';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.className = 'btn-commander';
    nextBtn.onclick = () => showPage(currentPage + 1);
    controls.appendChild(nextBtn);
  }

  // Initialiser la pagination
  showPage(1);

  if (!form) return;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const textarea = form.querySelector('textarea[name="commentaire"]');
    const commentaire = textarea.value.trim();

    if (!commentaire) {
      alert('Veuillez écrire un commentaire.');
      return;
    }

    const formData = new FormData();
    formData.append('commentaire', commentaire);

    try {
      const response = await fetch('add_comment.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });
      const result = await response.json();

      if (result.success) {
        alert('Merci pour votre commentaire !');
        if (commentsList) {
          const div = document.createElement('div');
          div.className = 'comment';
          div.style.borderBottom = '1px solid #ccc';
          div.style.marginBottom = '15px';
          div.style.paddingBottom = '10px';
          div.innerHTML = `<h4>${result.nom} &lt;${result.email}&gt;</h4>
                           <p>${result.commentaire.replace(/\n/g, '<br>')}</p>
                           <small>Posté le ${result.date_ajout}</small>`;
          commentsList.prepend(div);

          // Réaffiche la première page avec le nouveau commentaire
          showPage(1);
        }
        textarea.value = '';
      } else {
        alert('Erreur : ' + result.message);
      }
    } catch (error) {
      alert('Erreur lors de l\'envoi : ' + error.message);
    }
  });
});
