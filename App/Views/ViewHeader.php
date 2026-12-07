<?php
namespace App\Views;

//Class ViewHeader
class ViewHeader{
    //ATTRIBUTS
    private ?string $title;
    private ?string $description;
    private ?string $buffer;

    //CONSTRUCTOR
    public function __construct(?string $title = "SelecTri", ?string $description = ''){
        $this->title = $title;
        $this->description = $description;
    }

    //GETTER ET SETTER

    //METHOD
    //Méthode pour mettre en mémoire tampon un template HTML
    public function launchBuffer():self{
        ob_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($this->title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($this->description) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/indexStyle.css">
    <link rel="stylesheet" href="/assets/css/consignes.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="icon" type="image/jpg" href="/assets/images/identite_site/g11.jpg">
</head>
<body>
    <header>
        <nav aria-label="navigateur-principal" class="header-nav">
            <a href="/" class="logo">
                <img src="/assets/images/identite_site/leafi-logo.svg" alt="Logo du site SelecTri">
                <span>
                    <span class="logo-selec">Selec</span><span class="logo-tri">Tri</span>
                </span>
            </a>
            <ul class="nav-menu">
                <li class="nav-tri nav-item"><a href="/recherche">Consignes de tri</a></li>
                <li class="nav-depot nav-item"><a href="#">Points de dépôts</a></li>
                <li class="nav-repair nav-item"><a href="#">Réparation</a></li>
                <li class="nav-defi nav-item"><a href="#">Défis</a></li>
<?php
                //TEST la $_SESSION pour savoir si l'admin est connecté
                if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
?>
                <li class="nav-admin nav-item"><a href="/admin/consignes">Gérer les consignes</a></li>
<?php
                }else{
?>
                <li class="nav-compte nav-item"><a href="#">Mon compte</a></li>
<?php
                }
?>
            </ul>
            <div class="header-actions">
<?php
                //TEST la $_SESSION pour savoir quel bouton afficher
                if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
?>
                <a class="btn-principal" id="header-btn" href="/deconnexion">Se déconnecter</a>
<?php
                }else{
?>
                <a class="btn-principal" id="header-btn" href="/connexion">Se connecter</a>
<?php
                }
?>
                <button class="js-btn-menu" aria-label="Ouvrir la navigation mobile" aria-expanded="false" type="button">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>
    </header>
<?php
        $this->buffer = ob_get_clean();
        return $this;
    }

    //Method pour afficher le contenu de la mémoire tampon
    public function display():void{
        echo $this->buffer;
    }
}
