<?php
namespace App\Models;
use App\Models\CRUD;

class Timbre extends CRUD {
    protected $table = 'timbre';
    protected $primaryKey = 'id';
    protected $fillable = ['nom', 'couleur', 'tirage', 'dimensions', 'pays_origine_id', 'etat_id', 'certifie_id', 'user_id'];
}