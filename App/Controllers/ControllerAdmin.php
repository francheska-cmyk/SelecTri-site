<?php
//Controller de la gestion des consignes de tri par l'admin (Model : ModelInstruction)
namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\ModelWasteCategory;

class ControllerAdmin extends Controller{
    //ATTRIBUTS

    //CONSTRUCTEUR

    //GETTER ET SETTER

    //METHODS
    //Tester la Session pour savoir si l'utilisateur a le droit d'accéder aux pages admin
    public function checkAdmin():void{
        if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
            header('location:/connexion');
            exit;
        }
    }

    //READ : liste des consignes (View : ViewAdmin)
    public function listInstructions():void{
        //1. Afficher le message laissé avant la redirection, puis l'effacer de la Session
        if(isset($_SESSION['message'])){
            $this->getView()->setMessage($_SESSION['message']);
            unset($_SESSION['message']);
        }

        //2. Demander les consignes au Model
        $data = $this->getModel()->findAll();

        //3. Passer les consignes à la View
        $this->getView()->setData($data);
    }

    //CREATE : formulaire d'ajout (View : ViewInstructionForm)
    public function addInstruction():void{
        //1. Donner à la View la liste des catégories et l'adresse du formulaire
        $modelCategory = new ModelWasteCategory($this->getModel()->getBDD());
        $this->getView()->setCategories($modelCategory->findAll())->setAction('/admin/consignes/ajouter')->setData([]);

        //2. Vérifier que l'on reçoit le formulaire
        if(!isset($_POST['submitConsigne'])){
            return;
        }

        //3. Garder la saisie pour la réafficher en cas d'erreur
        $this->getView()->setData($_POST);

        //4. Vérifier les champs vides
        if(empty(trim($_POST['content'])) || empty($_POST['id_waste_category'])){
            $this->getView()->setMessage('Veuillez remplir tous les champs.');
            return;
        }

        //5. Récupérer les données
        $content = trim($_POST['content']);
        $idCategory = (int) $_POST['id_waste_category'];

        //6. Vérifier que la catégorie existe en BDD
        if(!$modelCategory->setId($idCategory)->findById()){
            $this->getView()->setMessage("Cette catégorie n'existe pas.");
            return;
        }

        //7. Règle métier : une seule consigne par catégorie
        if($this->getModel()->setIdCategory($idCategory)->findByCategory()){
            $this->getView()->setMessage('Cette catégorie a déjà une consigne. Modifiez-la depuis la liste.');
            return;
        }

        //8. Donner les données au Model, puis lancer l'ajout
        $this->getModel()->setContent($content)->setIdCategory($idCategory)->add();

        //9. Retour à la liste avec un message
        $_SESSION['message'] = 'La consigne a bien été ajoutée.';
        header('location:/admin/consignes');
        exit;
    }

    //UPDATE : formulaire de modification (View : ViewInstructionForm)
    public function updateInstruction():void{
        //1. Récupérer l'id de la consigne dans l'URL
        $id = 0;
        if(isset($_GET['id'])){
            $id = (int) $_GET['id'];
        }

        //2. Vérifier que la consigne existe
        $consigne = $this->getModel()->setId($id)->findById();
        if(!$consigne){
            $_SESSION['message'] = 'Consigne introuvable.';
            header('location:/admin/consignes');
            exit;
        }

        //3. Donner à la View les catégories, l'adresse du formulaire et la consigne à préremplir
        $modelCategory = new ModelWasteCategory($this->getModel()->getBDD());
        $this->getView()->setCategories($modelCategory->findAll())->setAction('/admin/consignes/modifier?id='.$id)->setData($consigne);

        //4. Vérifier que l'on reçoit le formulaire
        if(!isset($_POST['submitConsigne'])){
            return;
        }

        //5. Garder la saisie pour la réafficher en cas d'erreur
        $this->getView()->setData($_POST);

        //6. Vérifier les champs vides
        if(empty(trim($_POST['content'])) || empty($_POST['id_waste_category'])){
            $this->getView()->setMessage('Veuillez remplir tous les champs.');
            return;
        }

        //7. Récupérer les données
        $content = trim($_POST['content']);
        $idCategory = (int) $_POST['id_waste_category'];

        //8. Vérifier que la catégorie existe en BDD
        if(!$modelCategory->setId($idCategory)->findById()){
            $this->getView()->setMessage("Cette catégorie n'existe pas.");
            return;
        }

        //9. Règle métier : la catégorie choisie ne doit pas avoir une AUTRE consigne
        $autreConsigne = $this->getModel()->setIdCategory($idCategory)->findByCategory();
        if($autreConsigne && $autreConsigne['id'] != $id){
            $this->getView()->setMessage('Cette catégorie a déjà une autre consigne.');
            return;
        }

        //10. Donner les données au Model, puis lancer la modification
        $this->getModel()->setId($id)->setContent($content)->setIdCategory($idCategory)->update();

        //11. Retour à la liste avec un message
        $_SESSION['message'] = 'La consigne a bien été modifiée.';
        header('location:/admin/consignes');
        exit;
    }

    //DELETE : suppression, uniquement depuis le formulaire en POST de la liste
    public function deleteInstruction():void{
        //1. Un simple lien (GET) ne peut pas supprimer : retour à la liste
        if(!isset($_POST['submitSupprimer'])){
            header('location:/admin/consignes');
            exit;
        }

        //2. Récupérer l'id de la consigne
        $id = (int) $_POST['id'];

        //3. Donner l'id au Model, puis lancer la suppression
        $this->getModel()->setId($id)->delete();

        //4. Retour à la liste avec un message
        $_SESSION['message'] = 'La consigne a bien été supprimée.';
        header('location:/admin/consignes');
        exit;
    }
}
