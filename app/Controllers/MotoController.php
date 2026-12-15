<?php 
namespace app\Controllers; 
use app\models\MotoModel;
use Flight; 
class MotoController {
    public static function liste(): void{
        $objetMoto = new MotoModel(Flight::db());
        $motos = $objetMoto->getAll();
        Flight::render("moto/liste", ['motos' => $motos]); 
    }
}