<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    protected $fillable = ['reclamation_id', 'message', 'user_id' , 'date_reponse' ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function reclamation(){
        return $this->belongsTo(Reclamation::class, 'reclamation_id');
    }
}
