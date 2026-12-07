<?php
//La View du formulaire d'ajout et de modification d'une consigne (page admin)
namespace App\Views;

use App\Views\View;

class ViewInstructionForm extends View{
    //ATTRIBUTS
    private string $message = '';
    private array $categories = [];
    private string $action = '';

    //CONSTRUCTOR

    //GETTER ET SETTER
    public function setMessage(string $newMessage):self{
        $this->message = $newMessage;
        return $this;
    }

    public function setCategories(array $newCategories):self{
        $this->categories = $newCategories;
        return $this;
    }

    public function setAction(string $newAction):self{
        $this->action = $newAction;
        return $this;
    }

    //METHODS
    //la méthode qui stocke en mémoire tampon le HTML à afficher
    public function launchBuffer():self{
        $data = $this->getData();

        //Texte et catégorie déjà saisis (vides lors d'un ajout)
        $content = '';
        $idChoisi = 0;
        if(isset($data['content'])){
            $content = $data['content'];
        }
        if(isset($data['id_waste_category'])){
            $idChoisi = (int) $data['id_waste_category'];
        }

        ob_start();
?>
    <main class="page-admin">
        <h1>Consigne de tri</h1>
        <p class="message-admin" role="alert"><?php echo $this->message ?></p>
        <form class="form-admin" action="<?= $this->action ?>" method="post">
            <label for="id_waste_category">Catégorie
            <select name="id_waste_category" id="id_waste_category">
                <option value="">-- Choisir une catégorie --</option>
<?php
                //Boucle d'affichage des catégories dans la liste déroulante
                foreach($this->categories as $row){
                    //La catégorie déjà choisie est sélectionnée
                    if($row['id'] == $idChoisi){
?>
                <option value="<?= $row['id'] ?>" selected><?= htmlspecialchars($row['name']) ?></option>
<?php
                    }else{
?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
<?php
                    }
                }
?>
            </select>
            </label>

            <label for="content">Consigne<textarea name="content" id="content" rows="6"><?= htmlspecialchars($content) ?></textarea></label>

            <div class="form-actions">
                <input class="btn-principal" type="submit" name="submitConsigne" value="Enregistrer">
                <a class="lien-annuler" href="/admin/consignes">Annuler</a>
            </div>
        </form>
    </main>
<?php
        //Récupération du HTML à afficher dans l'attribut buffer commun à toutes les Views
        $this->setBuffer(ob_get_clean());
        //Retour de l'objet entier pour permettre le chaînage de méthode
        return $this;
    }
}
