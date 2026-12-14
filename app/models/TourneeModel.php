<?php

class TourneeModel {


    // Enregistrer une tournée
    public static function insert($data) {

        $sql = "INSERT INTO tournee (
                    date_debut,
                    date_fin,
                    recette,
                    carburant,
                    id_livreur,
                    id_moto,
                    id_depot,
                    id_zone
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        Flight::db()->runQuery($sql, [
            $data['date_debut'],
            $data['date_fin'],
            $data['recette'],
            $data['carburant'],
            $data['id_livreur'],
            $data['id_moto'],
            $data['id_depot'],
            $data['id_zone']
        ]);

    }


    // Récupérer toutes les tournées
    public static function getAll() {

        $sql = "SELECT
                    t.*,
                    l.nom AS nom_livreur,
                    l.prenom AS prenom_livreur,
                    m.immatriculation,
                    d.nom AS nom_depot,
                    z.nom AS nom_zone,
                    dist.distance_km

                FROM tournee t

                JOIN livreur l
                    ON t.id_livreur = l.id_livreur

                JOIN moto m
                    ON t.id_moto = m.id_moto

                JOIN depot d
                    ON t.id_depot = d.id_depot

                JOIN zone z
                    ON t.id_zone = z.id_zone

                JOIN distance dist
                    ON dist.id_depot = t.id_depot
                    AND dist.id_zone = t.id_zone

                ORDER BY t.date_debut DESC";

        return Flight::db()->fetchAll($sql);
    }


    // Vérifier si le livreur possède déjà une autre tournée
    // qui chevauche la période demandée.
    public static function hasConflict($idLivreur, $debut, $fin) {

        $sql = "SELECT COUNT(*)
                FROM tournee
                WHERE id_livreur = ?
                AND date_debut < ?
                AND date_fin > ?";

        $count = Flight::db()->fetchField($sql, [
            $idLivreur,
            $fin,
            $debut
        ]);

        return $count > 0;
    }

}