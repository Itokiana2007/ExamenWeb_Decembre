<?php
namespace app\models ; 
use PDO; 
use Flight; 
class TourneeModel {


    public function __construct(private PDO $db) {}

    // Enregistrer une tournée
    public function insert($data) {
        $sql = "INSERT INTO tournee (
                    date_debut,
                    date_fin,
                    recette,
                    carburant,
                    livreur_id,
                    moto_id,
                    depot_id,
                    zone_id,
                    km
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        $data['date_debut'],
            $data['date_fin'],
            $data['recette'],
            $data['carburant'],
            $data['id_livreur'],
            $data['id_moto'],
            $data['id_depot'],
            $data['id_zone'],
            1000  
    ]);
    return $stmt->rowCount();
    }


    // Récupérer toutes les tournées
    public  function getAll(): array {

        $sql = "SELECT
                    t.*,
                    l.nom AS nom_livreur,
                    l.prenom AS prenom_livreur,
                    m.immatriculation,
                    d.nom AS nom_depot,
                    z.nom AS nom_zone,
                    dist.km AS distance_km

                FROM tournee t

                JOIN livreur l
                    ON t.livreur_id = l.id_livreur

                JOIN moto m
                    ON t.moto_id = m.id_moto

                JOIN depot d
                    ON t.depot_id = d.id_depot

                JOIN zone z
                    ON t.zone_id = z.id_zone

                JOIN distance dist
                    ON dist.depot_id = t.depot_id 
                    AND dist.zone_id = t.zone_id

                ORDER BY t.date_debut DESC";
        return $this->db->query( $sql)->fetchAll();
    }


    // Vérifier si le livreur possède déjà une autre tournée
    // qui chevauche la période demandée.
    public function hasConflict($idLivreur, $debut, $fin): bool {
    $sql = "SELECT COUNT(*)
            FROM tournee
            WHERE livreur_id = ?
            AND date_debut < ?
            AND date_fin > ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        $idLivreur,
        $fin,
        $debut
    ]);
    $count = $stmt->fetchColumn();
    return $count > 0;
}

}