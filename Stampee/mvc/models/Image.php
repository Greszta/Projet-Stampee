<?php
namespace App\Models;
use App\Models\CRUD;

class Image extends CRUD {
    protected $table = 'image';
    protected $primaryKey = 'id';
    protected $fillable = ['image_url', 'type', 'timbre_id'];

    public function getImagePrincipale($timbreId) {
        $sql = "SELECT * FROM $this->table
                    WHERE timbre_id = :timbre_id
                    AND type = :type";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':timbre_id', $timbreId);
        $stmt->bindValue(':type', 'principale');
        $stmt->execute();

        $count = $stmt->rowCount();
        
        if($count == 1){
            return $stmt->fetch();
        }else{
            return false;
        }    
    }
}