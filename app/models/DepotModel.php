<?php
class DepotModel {

    public static function getAll() {

        $sql = "SELECT * FROM depot ORDER BY nom";

        return Flight::db()->fetchAll($sql);
    }

}