<?php
namespace app\models; 
use PDO; 
class ZoneModel {
public function __construct(private PDO $db) {}
    public function getAll():array {
        $sql = "SELECT * FROM zone ORDER BY nom";
        return $this->db->query( $sql)->fetchAll();
    }
}