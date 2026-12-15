<?php
use app\Controllers\TourneeController;
use app\Controllers\MotoController;
use app\Controllers\LivreurController;



// Page d'accueil
Flight::route('GET /' , [TourneeController::class,'accueil']); 


//Afficher la liste des tournées
Flight::route('GET /tournees/',      [TourneeController::class,'liste']);

// Afficher le formulaire
Flight::route('GET /tournees/ajout',  [TourneeController::class, 'formulaire']);

// Enregistrer une tournée
Flight::route('POST /tournees/enregistrer', [TourneeController::class , 'enregistrer']);

       // moto 
Flight::route('GET /moto', [MotoController::class, 'liste']); 

       // livreur 
Flight::route('GET /livreur', [LivreurController::class, 'liste']); 