<?php

class ZoneModel {

    public static function getAll() {

        $sql = "SELECT * FROM zone ORDER BY nom";

        return Flight::db()->fetchAll($sql);
    }

}