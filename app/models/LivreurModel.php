<?php
namespace app\models;
use PDO ; 

class LivreurModel {
    public function __construct(private PDO $db) {}

    public function getAll(): array {
        $sql = "SELECT * FROM livreur ORDER BY nom";
        return $this->db->query( $sql)->fetchAll();
    }
}