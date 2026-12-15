<?php 
namespace app\Controllers; 
use app\models\LivreurModel; 
use Flight; 


class LivreurController {
    public static function liste():void {
        $objLivreur = new LivreurModel(Flight::db());
        $livreurs = $objLivreur->getAll();
        Flight::render("livreur/liste", ['livreurs'=>$livreurs]); 
    }
}