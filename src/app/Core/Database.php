<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {

    public static function Connect(){
        try{
            $conn = new PDO('mysql:host=localhost;dbname=Authentification', 'root', '');
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $conn;
        }catch(PDOException $e){
            die("Erreur de connexion au base de donnee " .$e->getMessage());
        }
    }
}