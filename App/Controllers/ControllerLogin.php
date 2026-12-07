<?php
//Controller de la page de connexion (Model : ModelAccount, View : ViewLogin)
namespace App\Controllers;

use App\Controllers\Controller;
use Utils\Utils;

class ControllerLogin extends Controller{
    //ATTRIBUTS

    //CONSTRUCTEUR

    //GETTER ET SETTER

    //METHODS
    public function seConnecter():void{
        //1. Vérifier que l'on reçoit le formulaire de connexion
        if(isset($_POST['submitConnexion'])){

            //2. Vérifier les champs : champs vide, format des données, nettoyage
            if(empty($_POST['email']) || empty($_POST['password'])){
                $this->getView()->setMessage('Veuillez remplir tous les champs');
                return;
            }

            //Vérification du format d'email
            if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
                $this->getView()->setMessage('Email pas au bon format');
                return;
            }

            //Nettoyer l'email. Le mot de passe n'est pas nettoyé : il n'est jamais affiché
            //et le nettoyer pourrait le modifier (un & deviendrait &amp;)
            $email = Utils::sanitize($_POST['email']);
            $password = $_POST['password'];

            //3. Demander au model d'aller trouver le compte
            //a. Donner l'email au Model, puis le Model lance findByEmail
            $data = $this->getModel()->setEmail($email)->findByEmail();

            //b. Vérifier la réponse : si je reçois un tableau de donnée, ou un false
            if(!$data){
                $this->getView()->setMessage('Email et/ou Mot de Passe incorrect');
                return;
            }

            //4. Vérifier les mots de passe
            if(!password_verify($password, $data['password'])){
                $this->getView()->setMessage('Email et/ou Mot de Passe incorrect');
                return;
            }

            //5. Connecter l'utilisateur
            //Nouvel identifiant de session à chaque connexion
            session_regenerate_id(true);
            $_SESSION['id'] = $data['id'];
            $_SESSION['firstname'] = $data['firstname'];
            $_SESSION['role'] = $data['role'];

            //6. Redirection : l'admin va sur la gestion des consignes, les autres sur l'accueil
            if($data['role'] == 'admin'){
                header('location:/admin/consignes');
                exit;
            }
            header('location:/');
            exit;
        }
    }
}
