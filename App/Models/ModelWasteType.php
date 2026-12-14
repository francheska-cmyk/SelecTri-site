<?php
//Class ModelWasteType : table waste_type (les déchets)
namespace App\Models;

use PDO, EXCEPTION;
use App\Models\Model;

class ModelWasteType extends Model{
    //ATTRIBUTS
    //les attributs correspondent aux champs de la table waste_type
    private ?int $id;
    private ?string $name;
    private ?int $idCategory;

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
    //Recherche des déchets dont le nom OU la catégorie contient le mot saisi (barre de recherche)
    public function search():?array{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT wt.id, wt.name, wc.name AS categorie FROM waste_type wt INNER JOIN waste_category wc ON wc.id = wt.id_waste_category WHERE wt.name LIKE ? OR wc.name LIKE ? ORDER BY wt.name');

            //2. Ajouter les % autour du mot cherché : % veut dire "n'importe quels caractères"
            $motCle = '%'.$this->name.'%';

            //3. Binding Param
            $req->bindParam(1,$motCle,PDO::PARAM_STR);
            $req->bindParam(2,$motCle,PDO::PARAM_STR);

            //4. Exécution de la requête
            $req->execute();

            //5. Retour des déchets trouvés
            return $req->fetchAll(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //Un déchet précis avec sa catégorie, son CO2 et sa consigne (fiche produit)
    public function findById():array | bool | null{
        try{
            //1. Préparation de la requête
            //LEFT JOIN sur instruction : la fiche s'affiche même si la catégorie n'a pas encore de consigne
            $req = $this->getBDD()->prepare('SELECT wt.id, wt.name, wc.name AS categorie, wc.co2_value_kg, i.content AS consigne FROM waste_type wt INNER JOIN waste_category wc ON wc.id = wt.id_waste_category LEFT JOIN instruction i ON i.id_waste_category = wc.id WHERE wt.id = ?');

            //2. Binding Param
            $req->bindParam(1,$this->id,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

            //4. Retour du déchet, ou false s'il n'existe pas
            return $req->fetch(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
}
