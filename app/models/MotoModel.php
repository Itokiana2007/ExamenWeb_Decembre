<?php

class MotoModel {

    public static function getAll() {

        $sql = "SELECT * FROM moto ORDER BY immatriculation";

        return Flight::db()->fetchAll($sql);
    }

}