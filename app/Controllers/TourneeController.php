<?php
namespace app\Controllers;
use app\models\DistanceModel;
use app\models\LivreurModel;
use app\models\MotoModel;
use app\models\DepotModel;
use app\models\ZoneModel;
use app\models\TourneeModel;
use Flight;
use PDO;

class TourneeController {


    public function accueil(){
        Flight::render("accueil"); 
    }
    // Afficher le formulaire
    public static function formulaire():void {
        $objetEtudiant = new LivreurModel(Flight::db()); 
        $objetMoto = new MotoModel(Flight::db());
        $objDepot = new DepotModel(Flight::db());
        $objZone = new ZoneModel(Flight::db());

        $motos = $objetMoto->getAll();
        $livreurs = $objetEtudiant->getAll();
        $depots = $objDepot->getAll();
        $zones = $objZone->getAll();
        Flight::render('tournees/formulaire', ['livreurs' => $livreurs , 'motos' => $motos , 'zones' => $zones , 'depots'=>$depots]); 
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
        $objTourneeModel = new TourneeModel(Flight::db()); 
        if ($objTourneeModel->hasConflict($idLivreur, $debut, $fin)) {
            Flight::halt(400, "Ce livreur possède déjà une tournée pendant cette période.");
        }

        // Vérifier que le couple dépôt / zone possède une distance
        $objDistance = new DistanceModel(Flight::db());
        $distance = $objDistance->getDistance($idDepot, $idZone);

        if (!$distance) {
            Flight::halt(400, "Aucune distance n'est définie pour ce dépôt et cette zone.");
        }

        // Enregistrement
        $objTourneeModel->insert([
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
        $objTournee = new TourneeModel(Flight::db());
        $tournees = $objTournee->getAll();
        Flight::render('tournees/liste', ['tournees' => $tournees]);
    }
}