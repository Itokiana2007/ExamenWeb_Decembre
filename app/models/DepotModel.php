<?php
namespace app\models; 
use PDO; 
class DepotModel {
    public function __construct(private PDO $db) {}

    public function getAll() {
        $sql = "SELECT * FROM depot ORDER BY nom";
        return $this->db->query( $sql)->fetchAll();
    }

}