<?php
//Controller de la recherche et de la fiche d'un déchet (Model : ModelWasteType)
namespace App\Controllers;

use App\Controllers\Controller;

class ControllerWaste extends Controller{
    //ATTRIBUTS

    //CONSTRUCTEUR

    //GETTER ET SETTER

    //METHODS
    //Barre de recherche (View : ViewSearch)
    public function searchWaste():void{
        //1. Vérifier que l'on reçoit une recherche
        if(!isset($_GET['q']) || empty(trim($_GET['q']))){
            //Pas de recherche : la page s'affiche sans résultat
            $this->getView()->setData([]);
            return;
        }

        //2. Récupérer le mot cherché (trim retire les espaces au début et à la fin)
        $motCle = trim($_GET['q']);

        //3. Donner le mot au Model, puis lancer la recherche
        $data = $this->getModel()->setName($motCle)->search();

        //4. Passer le mot cherché et les résultats à la View
        $this->getView()->setSearchTerm($motCle)->setData($data);
    }

    //Fiche d'un déchet (View : ViewFiche)
    public function displayInstruction():void{
        //1. Récupérer l'id du déchet dans l'URL. (int) le transforme en nombre entier
        $id = 0;
        if(isset($_GET['id'])){
            $id = (int) $_GET['id'];
        }

        //2. Donner l'id au Model, puis lancer findById()
        $data = $this->getModel()->setId($id)->findById();

        //3. Si le déchet n'existe pas, la View reçoit un tableau vide
        if(!$data){
            $this->getView()->setData([]);
            return;
        }

        //4. Passer le déchet à la View
        $this->getView()->setData($data);
    }
}
