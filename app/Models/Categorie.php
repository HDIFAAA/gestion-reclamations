<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
      protected $fillable = ['libelle'];

      public function reclamations(){
            return $this->hasMany(Reclamation::class, 'categorie_id');
      }
}
