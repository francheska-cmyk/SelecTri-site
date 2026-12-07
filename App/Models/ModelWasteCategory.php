<?php
//Class ModelWasteCategory : table waste_category (les catégories de déchets)
namespace App\Models;

use PDO, EXCEPTION;
use App\Models\Model;

class ModelWasteCategory extends Model{
    //ATTRIBUTS
    //les attributs correspondent aux champs de la table waste_category
    private ?int $id;
    private ?string $name;
    private ?float $co2ValueKg;

    //CONSTRUCTEUR

    //GETTER ET SETTER
    public function setId(int $newId):self{
        $this->id = $newId;
        return $this;
    }

    public function setName(string $newName):self{
        $this->name = $newName;
        return $this;
    }

    //METHODS
    //Toutes les catégories (liste déroulante du formulaire admin)
    public function findAll():?array{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT id, name, co2_value_kg FROM waste_category ORDER BY name');

            //2. Exécution de la requête
            $req->execute();

            //3. Retour des données
            return $req->fetchAll(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //Une catégorie précise, dont l'id a été conservé dans l'objet
    public function findById():array | bool | null{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT id, name, co2_value_kg FROM waste_category WHERE id = ?');

            //2. Binding Param : relier le ? de la requête à la valeur de l'attribut id
            $req->bindParam(1,$this->id,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

            //4. Retour de la catégorie, ou false si elle n'existe pas
            return $req->fetch(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
}
