<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
     protected $fillable = ['nom','prenom', 'email', 'mot_de_passe'];


     protected $hidden = ['mot_de_passe'];
     

     protected function casts(): array{
        return ['mot_de_passe' => 'hashed'];
    }


    public function getAuthPassword(){
        return $this->mot_de_passe;
    }


    public function client(){
        return $this->hasOne(Client::class, 'user_id');
    }


     public function agent()  {
        return $this->hasOne(Agent::class, 'user_id');
    }


    public function admin() {
        return $this->hasOne(Admin::class, 'user_id');
    }


    public function reponses()  {
        return $this->hasMany(Reponse::class, 'user_id');
    }

    /** Le rôle est déterminé par la table de profil où l'utilisateur apparaît. */
    public function role(): string
    {
        if ($this->admin) {
            return 'admin';
        }
        if ($this->agent) {
            return 'agent';
        }

        return 'client';
    }
}
