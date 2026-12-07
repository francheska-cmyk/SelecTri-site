//======================== Fenêtre de confirmation de suppression (page admin) =====================//

const modal = document.getElementById('modal-supprimer');
const modalId = document.getElementById('modal-id');
const modalCategorie = document.getElementById('modal-categorie');
const btnAnnuler = document.getElementById('modal-annuler');
const btnsSupprimer = document.querySelectorAll('.js-btn-supprimer');

if (modal) {
    //Boucle sur tous les boutons Supprimer de la liste
    for (let i = 0; i < btnsSupprimer.length; i++) {
        btnsSupprimer[i].addEventListener('click', function () {
            //On met l'id de la consigne dans le champ caché du formulaire de la fenêtre
            modalId.value = btnsSupprimer[i].dataset.id;
            //On affiche le nom de la catégorie dans le message
            modalCategorie.textContent = btnsSupprimer[i].dataset.categorie;
            //On ouvre la fenêtre
            modal.showModal();
        });
    }

    //Le bouton Annuler ferme la fenêtre sans rien supprimer
    btnAnnuler.addEventListener('click', function () {
        modal.close();
    });
}
