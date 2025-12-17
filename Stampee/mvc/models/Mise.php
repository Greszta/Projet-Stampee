<?php
namespace App\Models;
use App\Models\CRUD;

class Mise extends CRUD {
    protected $table = 'mise';
    protected $primaryKey = 'id';
    protected $fillable = ['montant', 'user_id', 'enchere_id'];

    public function getLastMise($enchereId) {
        $sql = "SELECT * FROM $this->table
                    WHERE enchere_id = :id
                    ORDER BY montant DESC
                    LIMIT 1";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $enchereId);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getByEnchere($enchereId) {
        return $this->selectWhere('enchere_id', $enchereId, 'DESC');
    }
}