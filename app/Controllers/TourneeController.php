<?php
namespace App\Controllers;

use app\models\LivreurModel;
use app\models\MotoModel;
use app\models\DepotModel;
use app\models\ZoneModel;
use Flight; 

class TourneeController {


    // Afficher le formulaire
    public static function formulaire() {

        $livreurs = LivreurModel::getAll();
        $motos = MotoModel::getAll();
        $depots = DepotModel::getAll();
        $zones = ZoneModel::getAll();

        Flight::render('tournees/formulaire', [
            'livreurs' => $livreurs,
            'motos' => $motos,
            'depots' => $depots,
            'zones' => $zones
        ]);

    }


    // Enregistrer une tournée
    public static function enregistrer() {

        $data = Flight::request()->data;

        $debut = $data->date_debut;
        $fin = $data->date_fin;

        $recette = $data->recette;
        $carburant = $data->carburant;

        $idLivreur = $data->id_livreur;
        $idMoto = $data->id_moto;
        $idDepot = $data->id_depot;
        $idZone = $data->id_zone;


        // Vérification des champs obligatoires
        if (
            empty($debut) ||
            empty($fin) ||
            $recette === null ||
            $carburant === null ||
            empty($idLivreur) ||
            empty($idMoto) ||
            empty($idDepot) ||
            empty($idZone)
        ) {

            Flight::halt(400, "Veuillez remplir tous les champs.");

        }


        // Vérifier les dates
        $dateDebut = strtotime($debut);
        $dateFin = strtotime($fin);

        if ($dateDebut === false || $dateFin === false || $dateFin <= $dateDebut) {

            Flight::halt(400, "La date de fin doit être postérieure à la date de début.");

        }


        // Vérifier les montants
        if (
            !is_numeric($recette) ||
            !is_numeric($carburant) ||
            $recette < 0 ||
            $carburant < 0
        ) {

            Flight::halt(400, "Les montants doivent être positifs.");

        }


        // Vérifier les conflits du livreur
        if (TourneeModel::hasConflict($idLivreur, $debut, $fin)) {

            Flight::halt(400, "Ce livreur possède déjà une tournée pendant cette période.");

        }


        // Vérifier que le couple dépôt / zone possède une distance
        $distance = DistanceModel::getDistance($idDepot, $idZone);

        if (!$distance) {

            Flight::halt(400, "Aucune distance n'est définie pour ce dépôt et cette zone.");

        }


        // Enregistrement
        TourneeModel::insert([
            'date_debut' => $debut,
            'date_fin' => $fin,
            'recette' => $recette,
            'carburant' => $carburant,
            'id_livreur' => $idLivreur,
            'id_moto' => $idMoto,
            'id_depot' => $idDepot,
            'id_zone' => $idZone
        ]);


        // Redirection vers la liste
        Flight::redirect('/tournees');

    }


    // Afficher la liste des tournées
    public static function liste() {

        $tournees = TourneeModel::getAll();

        Flight::render('tournees/liste', [
            'tournees' => $tournees
        ]);

    }
}