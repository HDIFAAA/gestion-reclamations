<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $fillable = [ 'titre', 'description', 'date_reclamation', 'statut', 'client_id', 'categorie_id', 'agent_id'];


    public function client(){
        return $this->belongsTo(Client::class, 'client_id', 'user_id');
    }
    public function categorie(){
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }
    public function agent(){
        return $this->belongsTo(Agent::class, 'agent_id', 'user_id');
    }
    public function reponse(){
        return $this->hasMany(Reponse::class, 'reclamation_id');
        }
   public function changementStatut(){
        return $this->hasMany(ChangementStatut::class, 'reclamation_id');
    }   

}
