<?php
//La View de la fiche d'un déchet
namespace App\Views;

use App\Views\View;

class ViewFiche extends View{
    //ATTRIBUT

    //CONSTRUCTOR

    //GETTER ET SETTER

    //METHODS
    //Renvoie l'icône qui correspond au nom de la catégorie
    public function iconeCategorie(string $categorie):string{
        switch($categorie){
            case 'Verre':
                return '/assets/images/illustrations/icone-bouteille-verre.png';
            case 'Plastique':
                return '/assets/images/illustrations/icons8-déchets-plastiques-100.png';
            case 'Métal':
                return '/assets/images/illustrations/icons8-boîte-de-conserve-48.png';
            case 'Carton':
                return '/assets/images/illustrations/icons8-carton-94.png';
            case 'Papier':
                return '/assets/images/illustrations/icons8-papier-48.png';
            case 'Biodéchets':
                return '/assets/images/illustrations/icons8-biodéchets-64.png';
            default:
                //Icône générique si la catégorie n'a pas d'image
                return '/assets/images/UI_icone/recycle.svg';
        }
    }

    //la méthode qui stocke en mémoire tampon le HTML à afficher
    public function launchBuffer():self{
        $data = $this->getData();
        ob_start();
?>
    <nav aria-label="fil d'Ariane">
        <ol class="breadcrumb">
            <li><a href="/">Accueil</a></li>
            <li><a href="/recherche">Consignes de tri</a></li>
            <li><span>Fiche produit</span></li>
        </ol>
    </nav>

    <main class="contenu-page">
    <section class="ficheProduit">
<?php
        //Le déchet n'existe pas
        if(empty($data)){
?>
        <p>Déchet introuvable.</p>
        <a class="btn-retour" href="/recherche">Retour à la recherche</a>
<?php
        }else{
?>
        <div class="ficheProduit-card">
            <div class="ficheProduit-header">
                <div class="ficheProduit-icone">
                    <img src="<?= $this->iconeCategorie($data['categorie']) ?>" alt="Icône <?= htmlspecialchars($data['categorie']) ?>">
                </div>
                <div>
                    <span class="ficheProduit-categorie"><?= htmlspecialchars($data['categorie']) ?></span>
                    <h1><?= htmlspecialchars($data['name']) ?></h1>
                </div>
            </div>

            <div class="ficheProduit-section">
                <h2>Où le jeter ?</h2>
<?php
            //La catégorie a-t-elle une consigne ?
            if(empty($data['consigne'])){
?>
                <p>Consigne non disponible pour ce déchet.</p>
<?php
            }else{
?>
                <p><?= nl2br(htmlspecialchars($data['consigne'])) ?></p>
<?php
            }
?>
            </div>
<?php
            //Affichage du CO2 seulement s'il est renseigné
            if(!empty($data['co2_value_kg'])){
?>
            <div class="ficheProduit-impact">
                <p>Bravo ! Ce geste évite environ <strong><?= $data['co2_value_kg'] ?> kg</strong> de CO2 <em>(estimation indicative)</em>.</p>
            </div>
<?php
            }
?>
            <a class="btn-retour" href="/recherche">Retour à la recherche</a>
        </div>
<?php
        }
?>
    </section>
    </main>
<?php
        //Récupération du HTML à afficher dans l'attribut buffer commun à toutes les Views
        $this->setBuffer(ob_get_clean());
        //Retour de l'objet entier pour permettre le chaînage de méthode
        return $this;
    }
}
