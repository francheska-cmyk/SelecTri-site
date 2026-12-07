<?php
//Class ModelAccount : table account (le compte administrateur)
namespace App\Models;

use PDO, EXCEPTION;
use App\Models\Model;

class ModelAccount extends Model{
    //ATTRIBUTS
    private ?string $email;

    //CONSTRUCTEUR

    //GETTER ET SETTER
    public function setEmail(string $newEmail):self{
        $this->email = $newEmail;
        return $this;
    }

    //METHODS
    //Cherche le compte dont l'email a été conservé dans l'objet, avec le nom de son rôle
    public function findByEmail():array | bool | null{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT a.id, a.email, a.password, a.firstname, r.name AS role FROM account a INNER JOIN role r ON r.id = a.id_role WHERE a.email = ?');

            //2. Binding Param
            $req->bindParam(1,$this->email,PDO::PARAM_STR);

            //3. Exécution de la requête
            $req->execute();

            //4. Retour du compte, ou false si l'email n'existe pas
            return $req->fetch(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
}
