<?php 
namespace app\Controllers; 
use Flight; 
class MotoController {
    public static function liste(){
        Flight::render("moto/liste"); 
    }
}