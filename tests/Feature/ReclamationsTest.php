<?php

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\Reclamation;
use App\Models\User;

/** Crée un utilisateur avec son profil (admin, agent ou client). */
function creerUtilisateur(string $role, string $specialite = 'informatique'): User
{
    $user = User::create([
        'nom' => $role, 'prenom' => 'test',
        'email' => uniqid($role) . '@test.ma', 'mot_de_passe' => 'password123',
    ]);

    match ($role) {
        'admin' => Admin::create(['user_id' => $user->id]),
        'agent' => Agent::create(['user_id' => $user->id, 'specialite' => $specialite]),
        'client' => Client::create(['user_id' => $user->id, 'telephone' => (string) random_int(1000000000, 9999999999)]),
    };

    return $user;
}

/** Simule un utilisateur connecté (la session contient son id). */
function connecte(User $user): void
{
    test()->withSession(['user_id' => $user->id]);
}

function reclamation(User $client, ?User $agent, string $statut = 'nouvelle'): Reclamation
{
    return Reclamation::create([
        'titre' => 'Panne', 'description' => 'Ça ne marche pas',
        'statut' => $statut, 'client_id' => $client->id, 'agent_id' => $agent?->id,
        'categorie_id' => Categorie::firstOrCreate(['libelle' => 'informatique'])->id,
    ]);
}

/* ------------------------- Authentification ------------------------- */

test('la connexion redirige chaque rôle vers son espace', function () {
    foreach (['admin' => '/admin', 'agent' => '/agent', 'client' => '/client'] as $role => $url) {
        $user = creerUtilisateur($role);
        $this->post('/front', ['email' => $user->email, 'password' => 'password123'])->assertRedirect($url);
    }
});

test('un mauvais mot de passe est refusé', function () {
    $user = creerUtilisateur('client');

    $this->post('/front', ['email' => $user->email, 'password' => 'faux'])
        ->assertRedirect()->assertSessionHas('error');
    $this->assertNull(session('user_id'));
});

test('la déconnexion vide la session', function () {
    connecte(creerUtilisateur('client'));

    $this->post('/logout')->assertRedirect('/front');
    $this->assertNull(session('user_id'));
});

test('l\'inscription crée un client avec un mot de passe haché', function () {
    $this->post('/register', [
        'nom' => 'Alaoui', 'prenom' => 'Sara', 'telephone' => '0612345678',
        'email' => 'sara@test.ma', 'mot_de_passe' => 'password123', 'mot_de_passe_confirmation' => 'password123',
    ])->assertRedirect('/front');

    $user = User::where('email', 'sara@test.ma')->first();
    expect($user->role())->toBe('client')
        ->and($user->mot_de_passe)->not->toBe('password123');
});

/* ------------------------- Contrôle d'accès ------------------------- */

test('un visiteur non connecté est renvoyé vers la connexion', function () {
    $this->get('/mes-reclamations')->assertRedirect('/front');
    $this->get('/admin')->assertRedirect('/front');
});

test('un rôle ne peut pas accéder à l\'espace d\'un autre', function () {
    connecte(creerUtilisateur('client'));
    $this->get('/admin')->assertForbidden();
    $this->get('/agent/reclamations')->assertForbidden();
    $this->get('/agents')->assertForbidden();
});

/* ------------------------- Workflow complet ------------------------- */

test('une réclamation est affectée à l\'agent de la catégorie le moins chargé', function () {
    $client = creerUtilisateur('client');
    $occupe = creerUtilisateur('agent');
    $libre = creerUtilisateur('agent');
    reclamation($client, $occupe);                       // $occupe a déjà 1 réclamation à traiter
    $categorie = Categorie::where('libelle', 'informatique')->first();

    connecte($client);
    $this->post('/reclamations', ['titre' => 'Nouvelle', 'description' => 'x', 'categorie_id' => $categorie->id])
        ->assertRedirect('/mes-reclamations');

    expect(Reclamation::where('titre', 'Nouvelle')->first()->agent_id)->toBe($libre->id);
});

test('cycle de vie : nouvelle -> en cours -> résolue -> clôturée, avec historique', function () {
    $client = creerUtilisateur('client');
    $agent = creerUtilisateur('agent');
    $r = reclamation($client, $agent);

    connecte($agent);
    $this->post("/agent/reclamations/{$r->id}/demarrer")->assertRedirect();
    $this->post("/agent/reclamations/{$r->id}/repondre", ['message' => 'Je regarde'])->assertRedirect();
    $this->post("/agent/reclamations/{$r->id}/resoudre")->assertRedirect();
    expect($r->fresh()->statut)->toBe('resolue');

    connecte($client);
    $this->post("/reclamations/{$r->id}/confirmer")->assertRedirect('/mes-reclamations');

    expect($r->fresh()->statut)->toBe('cloturee')
        ->and($r->changementStatut()->count())->toBe(3)
        ->and($r->reponse()->count())->toBe(1);
});

test('on ne peut pas sauter une étape du workflow', function () {
    $client = creerUtilisateur('client');
    $agent = creerUtilisateur('agent');
    $r = reclamation($client, $agent);                    // statut nouvelle

    connecte($agent);
    $this->post("/agent/reclamations/{$r->id}/resoudre")->assertNotFound();
});

test('un client ne peut agir que sur ses propres réclamations', function () {
    $proprietaire = creerUtilisateur('client');
    $intrus = creerUtilisateur('client');
    $r = reclamation($proprietaire, creerUtilisateur('agent'), 'resolue');

    connecte($intrus);
    $this->post("/reclamations/{$r->id}/confirmer")->assertNotFound();
});

test('un agent ne peut pas traiter la réclamation d\'un autre agent', function () {
    $r = reclamation(creerUtilisateur('client'), creerUtilisateur('agent'));

    connecte(creerUtilisateur('agent'));
    $this->post("/agent/reclamations/{$r->id}/demarrer")->assertNotFound();
});

/* ------------------------- Administration ------------------------- */

test('un nouvel agent reprend les réclamations restées sans agent', function () {
    $r = reclamation(creerUtilisateur('client'), null);   // catégorie informatique, sans agent

    connecte(creerUtilisateur('admin'));
    $this->post('/agents', [
        'nom' => 'Ali', 'prenom' => 'Agent', 'email' => 'ali@test.ma',
        'mot_de_passe' => 'password123', 'mot_de_passe_confirmation' => 'password123',
        'specialite' => 'informatique',
    ])->assertRedirect('/agents');

    expect($r->fresh()->agent_id)->toBe(User::where('email', 'ali@test.ma')->first()->id);
});

test('une spécialité qui n\'est pas une catégorie est refusée', function () {
    connecte(creerUtilisateur('admin'));
    $this->post('/agents', [
        'nom' => 'Ali', 'prenom' => 'Agent', 'email' => 'ali@test.ma',
        'mot_de_passe' => 'password123', 'mot_de_passe_confirmation' => 'password123',
        'specialite' => 'cuisine',
    ])->assertSessionHasErrors('specialite');
});

test('renommer une catégorie renomme la spécialité des agents', function () {
    $agent = creerUtilisateur('agent');
    $categorie = Categorie::create(['libelle' => 'informatique']);

    connecte(creerUtilisateur('admin'));
    $this->put("/categories/{$categorie->id}", ['libelle' => 'numérique'])->assertRedirect('/categories');

    expect(Agent::find($agent->id)->specialite)->toBe('numérique');
});

test('on ne supprime pas une catégorie ou un agent qui ont des réclamations', function () {
    $agent = creerUtilisateur('agent');
    $r = reclamation(creerUtilisateur('client'), $agent);

    connecte(creerUtilisateur('admin'));
    $this->delete("/categories/{$r->categorie_id}")->assertSessionHas('error');
    $this->delete("/agents/{$agent->id}")->assertSessionHas('error');

    expect(Categorie::find($r->categorie_id))->not->toBeNull()
        ->and(Agent::find($agent->id))->not->toBeNull();
});

test('le seeder est rejouable sans doublons', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(4)->and(Categorie::count())->toBe(5);
});

test('les pages principales de chaque rôle s\'affichent', function () {
    $client = creerUtilisateur('client');
    $agent = creerUtilisateur('agent');
    $r = reclamation($client, $agent, 'en_cours');

    $this->get('/front')->assertOk();
    $this->get('/register')->assertOk();

    connecte($client);
    $this->get('/client')->assertOk();
    $this->get('/mes-reclamations')->assertOk()->assertSee('Panne');
    $this->get('/reclamations/create')->assertOk();

    connecte($agent);
    $this->get('/agent')->assertOk();
    $this->get('/agent/reclamations')->assertOk()->assertSee('Panne');

    connecte(creerUtilisateur('admin'));
    foreach (['/admin', '/admin/reclamations', '/agents', '/agents/create', '/categories', '/categories/create'] as $url) {
        $this->get($url)->assertOk();
    }
});
