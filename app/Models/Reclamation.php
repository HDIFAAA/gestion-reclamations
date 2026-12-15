<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Reclamation extends Model
{
    public const NOUVELLE = 'nouvelle';
    public const EN_COURS = 'en_cours';
    public const RESOLUE = 'resolue';
    public const CLOTUREE = 'cloturee';

    /** Libellés affichés pour chaque statut. */
    public const LIBELLES = [
        self::NOUVELLE => 'Nouvelle',
        self::EN_COURS => 'En cours',
        self::RESOLUE => 'Résolue',
        self::CLOTUREE => 'Clôturée',
    ];

    protected $fillable = ['titre', 'description', 'statut', 'client_id', 'categorie_id', 'agent_id'];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'user_id');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'user_id');
    }

    public function reponse()
    {
        return $this->hasMany(Reponse::class, 'reclamation_id');
    }

    public function changementStatut()
    {
        return $this->hasMany(ChangementStatut::class, 'reclamation_id');
    }

    public function libelleStatut(): string
    {
        return self::LIBELLES[$this->statut] ?? $this->statut;
    }

    /**
     * Change le statut ET enregistre l'historique dans la même transaction :
     * les deux opérations réussissent ensemble ou échouent ensemble.
     */
    public function changerStatut(string $nouveauStatut): void
    {
        DB::transaction(function () use ($nouveauStatut) {
            $ancienStatut = $this->statut;

            $this->update(['statut' => $nouveauStatut]);

            ChangementStatut::create([
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => $nouveauStatut,
                'reclamation_id' => $this->id,
            ]);
        });
    }
}
