<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class EtudiantModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
    public function ajoutEtudiant($nom , $prenom , $email , $promo){   
        $st = $this->db->prepare('insert into etudiant(nom, prenom, email, promo) values(? , ? , ? , ?)');
        $st->execute([$nom, $prenom, $email, $promo]);
    }

    public function delete(int $id) {
        $st = $this->db->prepare('DELETE FROM etudiant WHERE id = ?');
        $st->execute([$id]);
    }
}
