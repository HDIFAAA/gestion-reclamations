<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Admin;
use App\Models\Categorie;
use App\Models\Agent;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   public function run()
   {
         foreach (['informatique', 'électronique', 'électroménager', 'automobile', 'immobilier'] as $libelle) {
            Categorie::create(['libelle' => $libelle]);
   }

   $admin = User::create(['nom'=>'houdayfa', 'email'=>'houdayfa@gmail.com', 'mot_de_passe'=>'houdayfa']);

   Admin::create(['user_id'=>$admin->id]);

   $agent=User::create(['nom'=>'ahmed', 'email'=>'ahmed@gmail.com' , 'mot_de_passe'=>'ahmed']);
   Agent::create(['user_id'=>$agent->id,'specialite'=>'informatique']);

   $client=User::create(['nom'=>'sara', 'email'=>'sara@gmail.com', 'mot_de_passe'=>'sara']);
   Client::create(['user_id'=>$client->id,'telephone'=>'066896256']);

   }
} 
