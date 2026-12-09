<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{   protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $fillable=['user_id', 'specialite'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
     public function reclamations(){
        return $this->hasMany(Reclamation::class, 'agent_id' , 'user_id');
     }
}
