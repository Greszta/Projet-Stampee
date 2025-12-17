<?php
namespace App\Models;
use App\Models\CRUD;

class Enchere extends CRUD {
    protected $table = 'enchere';
    protected $primaryKey = 'id';
    protected $fillable = ['prix_plancher', 'coups_de_coeur', 'date_debut', 'date_fin', 'timbre_id'];
}