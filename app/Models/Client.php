<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = ['user_id', 'telephone'];
    


    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

   public function reclamations(){
        return $this->hasMany(Reclamation::class, 'client_id');
   }
   
}
