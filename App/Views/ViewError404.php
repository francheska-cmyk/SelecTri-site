<?php
//La View de la page d'erreur 404 (page introuvable)
namespace App\Views;

use App\Views\View;

class ViewError404 extends View{
    //ATTRIBUT

    //CONSTRUCTOR

    //GETTER ET SETTER

    //METHODS
    //la méthode qui stocke en mémoire tampon le HTML à afficher
    public function launchBuffer():self{
        ob_start();
?>
    <main class="page-404">
        <img src="/assets/images/identite_site/leafi-recherche.svg" alt="" class="page-404-leafi">
        <p class="page-404-code">404</p>
        <h1>Oups ! Cette page n'existe pas.</h1>
        <p>Leafi a cherché partout, mais la page demandée est introuvable.</p>
        <div class="page-404-actions">
            <a class="btn-principal" href="/">Retour à l'accueil</a>
            <a class="btn-modifier" href="/recherche">Chercher un déchet</a>
        </div>
    </main>
<?php
        //Récupération du HTML à afficher dans l'attribut buffer commun à toutes les Views
        $this->setBuffer(ob_get_clean());
        //Retour de l'objet entier pour permettre le chaînage de méthode
        return $this;
    }
}
