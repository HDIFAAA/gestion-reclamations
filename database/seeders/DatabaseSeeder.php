<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Peut être relancé sans créer de doublons (firstOrCreate). */
    public function run(): void
    {
        foreach (['informatique', 'électronique', 'électroménager', 'automobile', 'immobilier'] as $libelle) {
            Categorie::firstOrCreate(['libelle' => $libelle]);
        }

        $admin = User::firstOrCreate(
            ['email' => 'houdayfa@gmail.com'],
            ['nom' => 'houdayfa', 'prenom' => 'admin', 'mot_de_passe' => 'houdayfa'],
        );
        Admin::firstOrCreate(['user_id' => $admin->id]);

        $agents = [
            ['ahmed@gmail.com', 'ahmed', 'informatique'],
            ['youssef@gmail.com', 'youssef', 'électronique'],
        ];
        foreach ($agents as [$email, $nom, $specialite]) {
            $agent = User::firstOrCreate(
                ['email' => $email],
                ['nom' => $nom, 'prenom' => 'agent', 'mot_de_passe' => $nom],
            );
            Agent::firstOrCreate(['user_id' => $agent->id], ['specialite' => $specialite]);
        }

        $client = User::firstOrCreate(
            ['email' => 'sara@gmail.com'],
            ['nom' => 'sara', 'prenom' => 'client', 'mot_de_passe' => 'sara'],
        );
        Client::firstOrCreate(['user_id' => $client->id], ['telephone' => '0668962560']);
    }
}
