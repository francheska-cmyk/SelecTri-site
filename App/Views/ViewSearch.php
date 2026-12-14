<?php
//La View de la page de recherche
namespace App\Views;

use App\Views\View;

class ViewSearch extends View{
    //ATTRIBUT
    private string $searchTerm = '';

    //CONSTRUCTOR

    //GETTER ET SETTER
    public function setSearchTerm(string $newSearchTerm):self{
        $this->searchTerm = $newSearchTerm;
        return $this;
    }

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
        ob_start();
?>
    <main class="contenu-page">
    <section class="hero">
        <div class="hero-card">
            <h1>Trier ses déchets, simplement</h1>
            <p>Cherche un déchet et trouve la bonne consigne de tri.</p>
            <form class="hero-search-row" action="/recherche" method="get">
                <div class="hero-search">
                    <input type="text" name="q" id="input-search" placeholder="Emballage, produit, objet..."
                           value="<?= htmlspecialchars($this->searchTerm) ?>" autocomplete="off" minlength="1">
                    <button class="btn-clear" id="btn-clear" type="button" aria-label="effacer la recherche">X</button>
                    <button class="btn-search" type="submit" aria-label="lancer la recherche">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="#000000" viewBox="0 0 256 256">
                            <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section id="section-resultats">
<?php
        //Si une recherche a été faite
        if($this->searchTerm != ''){
            //Aucun résultat
            if(empty($this->getData())){
?>
        <article class="message-erreur-recherche">
            <h2>Aucun résultat pour "<?= htmlspecialchars($this->searchTerm) ?>"</h2>
            <p>Ce déchet n'existe pas encore dans notre base de données.</p>
            <p>Essaie avec : <strong>bouteille</strong>, <strong>canette</strong>, <strong>pot</strong>...</p>
        </article>
<?php
            }else{
?>
        <h2>Résultats pour "<?= htmlspecialchars($this->searchTerm) ?>"</h2>
        <div class="resultats-list">
<?php
                //Boucle d'affichage des déchets trouvés
                foreach($this->getData() as $row){
?>
            <a class="card-dechet-resultat" href="/fiche?id=<?= $row['id'] ?>">
                <div class="categorie-icone">
                    <img src="<?= $this->iconeCategorie($row['categorie']) ?>" alt="Icône <?= htmlspecialchars($row['categorie']) ?>">
                </div>
                <div class="card-titre">
                    <h2><?= htmlspecialchars($row['categorie']) ?></h2>
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                </div>
                <span class="btn-chevron">›</span>
            </a>
<?php
                }
?>
        </div>
<?php
            }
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
