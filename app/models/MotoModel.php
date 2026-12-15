<?php
namespace app\models; 
use PDO; 
class MotoModel {
    public function __construct(private PDO $db) {}
    public function getAll(): array {
        $sql = "SELECT * FROM moto ORDER BY immatriculation";
        return $this->db->query( $sql)->fetchAll();
    }

}