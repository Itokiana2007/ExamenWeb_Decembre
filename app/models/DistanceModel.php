<?php
namespace app\models;

use Flight;
use PDO; 

class DistanceModel {
    public function __construct(private PDO $db) {}

    public function getAll(): array {
        $sql = "SELECT * FROM distance";
        return $this->db->query( $sql)->fetchAll();
    }


    public function getDistance($idDepot, $idZone) {
        $sql = "SELECT km
                FROM distance
                WHERE depot_id = ?
                AND zone_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idDepot, $idZone]);
        $count = $stmt->fetchColumn();
        return $count;
    }

}