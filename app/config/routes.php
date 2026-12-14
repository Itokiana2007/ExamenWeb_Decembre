<?php

// Afficher la liste des tournées
Flight::route('GET /tournees', [
    'TourneeController',
    'liste'
]);


// Afficher le formulaire
Flight::route('GET /tournees/nouveau', [
    'TourneeController',
    'formulaire'
]);


// Enregistrer une tournée
Flight::route('POST /tournees/enregistrer', [
    'TourneeController',
    'enregistrer'
]);