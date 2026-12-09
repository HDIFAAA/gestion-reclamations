<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangementStatut extends Model
{
    protected $table = 'changements_statut';
    protected $fillable = ['ancien_statut', 'nouveau_statut', 'reclamation_id'];

    public function reclamation(){
        return $this->belongsTo(Reclamation::class, 'reclamation_id');
    }

}
