<?php
//ROUTEUR
//Démarrage de la session
session_start();

//Autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

//Avec le serveur intégré de PHP (php -S) : si le fichier demandé existe (CSS, JS, images...),
//on le laisse servir directement, sans passer par le routeur
if(PHP_SAPI == 'cli-server'){
    //rawurldecode : dans une URL, les accents et les espaces sont encodés (é devient %C3%A9)
    $fichier = __DIR__ . rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if($fichier != __DIR__ . '/' && is_file($fichier)){
        return false;
    }
}

use Utils\Utils;
use App\Controllers\ControllerWaste;
use App\Controllers\ControllerLogin;
use App\Controllers\ControllerAdmin;
use App\Models\ModelWasteType;
use App\Models\ModelAccount;
use App\Models\ModelInstruction;
use App\Views\ViewHome;
use App\Views\ViewSearch;
use App\Views\ViewFiche;
use App\Views\ViewLogin;
use App\Views\ViewAdmin;
use App\Views\ViewInstructionForm;
use App\Views\ViewError404;

//1. Récupérer l'url demandée par l'utilisateur
$url = parse_url($_SERVER['REQUEST_URI']);

//2. Récupérer le path de l'url : ce qui vient après le nom de domaine
$path = isset($url['path']) ? $url['path'] : '/';

//3. Appeler le Controller lié à la route demandée
switch($path){
    case '/':
        //Page d'accueil : pas de données, on affiche directement la View
        $view = new ViewHome("SelecTri - Trier ses déchets à Toulouse", "Trouvez la bonne consigne de tri pour vos déchets à Toulouse, les points de dépôt proches et les réparateurs labellisés.");
        $view->displayAll();
        break;

    case '/recherche':
        $controller = new ControllerWaste(new ModelWasteType(Utils::connect()), new ViewSearch("SelecTri - Rechercher un déchet", "Recherchez un déchet et découvrez dans quelle poubelle le jeter à Toulouse."));
        $controller->searchWaste();
        $controller->render();
        break;

    case '/fiche':
        $controller = new ControllerWaste(new ModelWasteType(Utils::connect()), new ViewFiche("SelecTri - Fiche produit", "La consigne de tri de ce déchet et une estimation du CO2 évité."));
        $controller->displayInstruction();
        $controller->render();
        break;

    //CONNEXION ET DECONNEXION DE L'ADMIN
    case '/connexion':
        $controller = new ControllerLogin(new ModelAccount(Utils::connect()), new ViewLogin("SelecTri - Connexion", "Connexion à l'espace d'administration de SelecTri."));
        //Formulaire de connexion
        $controller->seConnecter();
        //Rendu de l'affichage
        $controller->render();
        break;

    case '/deconnexion':
        //Destruction de la session
        session_destroy();
        //Redirection vers la page d'accueil
        header('location:/');
        exit;

    //GESTION DES CONSIGNES PAR L'ADMIN (CRUD)
    case '/admin/consignes':
        $controller = new ControllerAdmin(new ModelInstruction(Utils::connect()), new ViewAdmin("SelecTri - Gestion des consignes", "Espace d'administration des consignes de tri."));
        $controller->checkAdmin();
        $controller->listInstructions();
        $controller->render();
        break;

    case '/admin/consignes/ajouter':
        $controller = new ControllerAdmin(new ModelInstruction(Utils::connect()), new ViewInstructionForm("SelecTri - Ajouter une consigne", "Espace d'administration des consignes de tri."));
        $controller->checkAdmin();
        $controller->addInstruction();
        $controller->render();
        break;

    case '/admin/consignes/modifier':
        $controller = new ControllerAdmin(new ModelInstruction(Utils::connect()), new ViewInstructionForm("SelecTri - Modifier une consigne", "Espace d'administration des consignes de tri."));
        $controller->checkAdmin();
        $controller->updateInstruction();
        $controller->render();
        break;

    case '/admin/consignes/supprimer':
        $controller = new ControllerAdmin(new ModelInstruction(Utils::connect()), new ViewAdmin("SelecTri - Supprimer une consigne", "Espace d'administration des consignes de tri."));
        $controller->checkAdmin();
        $controller->deleteInstruction();
        break;

    default:
        //Page introuvable : code HTTP 404 puis affichage de la page d'erreur
        http_response_code(404);
        $view = new ViewError404("SelecTri - Page introuvable", "Cette page n'existe pas sur SelecTri.");
        $view->displayAll();
        break;
}
