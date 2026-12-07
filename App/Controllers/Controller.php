<?php
namespace App\Controllers;

use App\Models\Model;
use App\Views\View;

//Class Controller : regroupe le code commun à tous les Controller
class Controller{
    //ATTRIBUTS
    private Model $model; //Peut contenir n'importe quelle class héritant de Model
    private View $view; //Peut contenir n'importe quelle class héritant de View

    //CONSTRUCTOR
    public function __construct(Model $model, View $view){
        $this->model = $model;
        $this->view = $view;
    }

    //GETTER ET SETTER
    public function getModel():Model{
        return $this->model;
    }

    public function setModel(Model $newModel):self{
        $this->model = $newModel;
        return $this;
    }

    public function getView():View{
        return $this->view;
    }

    public function setView(View $newView):self{
        $this->view = $newView;
        return $this;
    }

    //METHODS
    //Affichage de la page entière (header + contenu de la View + footer)
    public function render():void{
        $this->view->displayAll();
    }
}
