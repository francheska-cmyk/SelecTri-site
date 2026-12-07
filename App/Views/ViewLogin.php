<?php
//La View de la page de connexion
namespace App\Views;

use App\Views\View;

class ViewLogin extends View{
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
        <h1>Connexion</h1>
        <p class="message-admin" role="alert"><?php echo $this->message ?></p>
        <form class="form-admin" action="/connexion" method="post">
            <label for="email">Votre Email<input type="email" id="email" name="email"></label>
            <label for="password">Votre Mot de Passe<input type="password" id="password" name="password"></label>
            <div class="form-actions">
                <input class="btn-principal" type="submit" name="submitConnexion" value="Se Connecter">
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
