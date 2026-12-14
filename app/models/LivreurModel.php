<?php

class LivreurModel {

    public static function getAll() {

        $sql = "SELECT * FROM livreur ORDER BY nom";

        return Flight::db()->fetchAll($sql);
    }

}