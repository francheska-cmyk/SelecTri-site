<?php
//La View de la liste des consignes (page admin)
namespace App\Views;

use App\Views\View;

class ViewAdmin extends View{
    //ATTRIBUT
    private string $message = '';

    //CONSTRUCTOR

    //GETTER ET SETTER
    public function setMessage(string $newMessage):self{
        $this->message = $newMessage;
        return $this;
    }

    //METHODS
    //la méthode qui stocke en mémoire tampon le HTML à afficher
    public function launchBuffer():self{
        ob_start();
?>
    <main class="page-admin">
        <h1>Gestion des consignes de tri</h1>
        <p class="message-admin" role="alert"><?php echo $this->message ?></p>
        <a class="btn-principal btn-ajouter" href="/admin/consignes/ajouter">Ajouter une consigne</a>

        <table class="table-admin">
            <thead>
                <tr>
                    <th scope="col">Catégorie</th>
                    <th scope="col">Consigne</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
<?php
                //Boucle d'affichage des consignes
                foreach($this->getData() as $row){
?>
                <tr>
                    <td class="td-categorie"><?= htmlspecialchars($row['categorie']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['content'])) ?></td>
                    <td class="actions-admin">
                        <a class="btn-modifier" href="/admin/consignes/modifier?id=<?= $row['id'] ?>">Modifier</a>
                        <button class="btn-supprimer js-btn-supprimer" type="button" data-id="<?= $row['id'] ?>" data-categorie="<?= htmlspecialchars($row['categorie']) ?>">Supprimer</button>
                    </td>
                </tr>
<?php
                }
?>
            </tbody>
        </table>

        <!-- Fenêtre de confirmation de suppression (ouverte par admin.js) -->
        <dialog class="modal-admin" id="modal-supprimer" aria-labelledby="modal-titre">
            <h2 id="modal-titre">Suppression d'une consigne</h2>
            <p>La consigne de la catégorie <strong id="modal-categorie"></strong> sera définitivement supprimée. Souhaitez-vous la supprimer ?</p>
            <form action="/admin/consignes/supprimer" method="post">
                <input type="hidden" name="id" id="modal-id" value="">
                <div class="modal-actions">
                    <button class="btn-modifier" type="button" id="modal-annuler">Non, annuler</button>
                    <input class="btn-supprimer" type="submit" name="submitSupprimer" value="Oui, supprimer">
                </div>
            </form>
        </dialog>
    </main>
    <script src="/assets/js/admin.js"></script>
<?php
        //Récupération du HTML à afficher dans l'attribut buffer commun à toutes les Views
        $this->setBuffer(ob_get_clean());
        //Retour de l'objet entier pour permettre le chaînage de méthode
        return $this;
    }
}
