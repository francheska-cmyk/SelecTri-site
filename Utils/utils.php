<?php
namespace Utils;

use PDO;

class Utils{
    //Connexion à la BDD. Les constantes DB_... viennent du fichier env.php
    public static function connect():PDO{
        return new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset='.DB_CHARSET, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    //Nettoyage d'une donnée reçue d'un formulaire
    public static function sanitize(string $data):string{
        return htmlentities(strip_tags(stripslashes(trim($data))));
    }
}
