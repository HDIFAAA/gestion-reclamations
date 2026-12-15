<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $fillable = ['user_id', 'specialite'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reclamations()
    {
        return $this->hasMany(Reclamation::class, 'agent_id', 'user_id');
    }

    /**
     * Choisit l'agent de la catégorie qui a le moins de réclamations à traiter
     * (répartition de la charge). Retourne null si aucun agent n'a cette spécialité.
     */
    public static function pourCategorie(string $libelle): ?self
    {
        return static::where('specialite', $libelle)
            ->withCount(['reclamations as en_attente' => fn ($q) => $q->whereIn('statut', [Reclamation::NOUVELLE, Reclamation::EN_COURS])])
            ->orderBy('en_attente')
            ->first();
    }

    /** Rattache à cet agent les réclamations de sa catégorie restées sans agent. */
    public function reprendreReclamationsOrphelines(): void
    {
        Reclamation::whereNull('agent_id')
            ->whereHas('categorie', fn ($q) => $q->where('libelle', $this->specialite))
            ->update(['agent_id' => $this->user_id]);
    }
}
