<?php
//Class ModelInstruction : table instruction (les consignes de tri)
namespace App\Models;

use PDO, EXCEPTION;
use App\Models\Model;

class ModelInstruction extends Model{
    //ATTRIBUTS
    //les attributs correspondent aux champs de la table instruction
    private ?int $id;
    private ?string $content;
    private ?int $idCategory;

    //CONSTRUCTEUR

    //GETTER ET SETTER
    public function setId(int $newId):self{
        $this->id = $newId;
        return $this;
    }

    public function setContent(string $newContent):self{
        $this->content = $newContent;
        return $this;
    }

    public function setIdCategory(int $newIdCategory):self{
        $this->idCategory = $newIdCategory;
        return $this;
    }

    //METHODS
    //READ : toutes les consignes avec le nom de leur catégorie (liste de la page admin)
    public function findAll():?array{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT i.id, i.content, wc.name AS categorie FROM instruction i INNER JOIN waste_category wc ON wc.id = i.id_waste_category ORDER BY wc.name');

            //2. Exécution de la requête
            $req->execute();

            //3. Retour des données
            return $req->fetchAll(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //READ : une consigne précise, dont l'id a été conservé dans l'objet
    public function findById():array | bool | null{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT id, content, id_waste_category FROM instruction WHERE id = ?');

            //2. Binding Param
            $req->bindParam(1,$this->id,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

            //4. Retour de la consigne, ou false si elle n'existe pas
            return $req->fetch(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //READ : la consigne d'une catégorie, dont l'id a été conservé dans l'objet
    public function findByCategory():array | bool | null{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('SELECT id, content, id_waste_category FROM instruction WHERE id_waste_category = ?');

            //2. Binding Param
            $req->bindParam(1,$this->idCategory,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

            //4. Retour de la consigne, ou false si la catégorie n'en a pas
            return $req->fetch(PDO::FETCH_ASSOC);

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //CREATE : ajoute la consigne conservée dans l'objet
    public function add():void{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('INSERT INTO instruction (content, id_waste_category) VALUES (?,?)');

            //2. Binding Param
            $req->bindParam(1,$this->content,PDO::PARAM_STR);
            $req->bindParam(2,$this->idCategory,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //UPDATE : modifie la consigne dont l'id est conservé dans l'objet
    public function update():void{
        try{
            //1. Préparation de la requête (NOW() = date et heure actuelles)
            $req = $this->getBDD()->prepare('UPDATE instruction SET content = ?, id_waste_category = ?, updated_at = NOW() WHERE id = ?');

            //2. Binding Param
            $req->bindParam(1,$this->content,PDO::PARAM_STR);
            $req->bindParam(2,$this->idCategory,PDO::PARAM_INT);
            $req->bindParam(3,$this->id,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }

    //DELETE : supprime la consigne dont l'id est conservé dans l'objet
    public function delete():void{
        try{
            //1. Préparation de la requête
            $req = $this->getBDD()->prepare('DELETE FROM instruction WHERE id = ?');

            //2. Binding Param
            $req->bindParam(1,$this->id,PDO::PARAM_INT);

            //3. Exécution de la requête
            $req->execute();

        }catch(EXCEPTION $error){
            die($error->getMessage());
        }
    }
}
