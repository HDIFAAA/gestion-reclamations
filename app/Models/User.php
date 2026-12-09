<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
     protected $fillable = ['nom','prenom', 'email', 'mot_de_passe'];


     protected $hidden = ['mot_de_passe'];
     

     protected function casts(): array{
        return ['mot_de_passe' => 'hashed'];
    }


    public function getAuthpassword(){
        return $this->mot_de_passe;
    }


    public function client(){
        return $this->hasone(Client::class, 'user_id');
    }


     public function agent()  {
        return $this->hasone(Agent::class, 'user_id');
    }


    public function admin() {
        return $this->hasone(Admin::class, 'user_id');
    }


    public function reponses()  {
        return $this->hasmany(Reponse::class, 'user_id');
    }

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
