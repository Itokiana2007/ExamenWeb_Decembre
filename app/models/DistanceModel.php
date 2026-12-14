<?php

class DistanceModel {

    public static function getAll() {

        $sql = "SELECT * FROM distance";

        return Flight::db()->fetchAll($sql);
    }


    public static function getDistance($idDepot, $idZone) {

        $sql = "SELECT distance_km
                FROM distance
                WHERE id_depot = ?
                AND id_zone = ?";

        return Flight::db()->fetchRow($sql, [
            $idDepot,
            $idZone
        ]);
    }

}