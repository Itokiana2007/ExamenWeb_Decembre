<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }
    public function showAjout(): void {
        Flight::render('ajout');
    }
    public function traitementAjout(): void {
        $req = Flight::request()->data;
        $nom = (string) $req->nom;
        $prenom = (string) $req->prenom;
        $email = (string) $req->email;
        $promo = (string) $req->promo;
        $model = new EtudiantModel(Flight::db());
        $model->ajoutEtudiant($nom , $prenom , $email , $promo);
        Flight::render('liste', ['etudiants' => $model->findAll()]);

    }

    public function supprimer(String $id): void {
       $model = new EtudiantModel(Flight::db()); 
        $model->delete($id);
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    } 
}
