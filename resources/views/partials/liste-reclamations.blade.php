{{-- Liste filtrable. Variables : $reclamations, $role --}}
@if($reclamations->isEmpty())
    <p class="vide">Aucune réclamation pour le moment.</p>
@else
    <div class="filtres">
        <button type="button" class="btn btn-clair btn-petit actif" data-filtre="tous">Toutes ({{ $reclamations->count() }})</button>
        @foreach(\App\Models\Reclamation::LIBELLES as $statut => $libelle)
            <button type="button" class="btn btn-clair btn-petit" data-filtre="{{ $statut }}">
                {{ $libelle }} ({{ $reclamations->where('statut', $statut)->count() }})
            </button>
        @endforeach
    </div>

    @foreach($reclamations as $reclamation)
        @include('partials.reclamation', ['reclamation' => $reclamation, 'role' => $role])
    @endforeach

    <p class="vide" data-aucun-resultat hidden>Aucune réclamation avec ce statut.</p>
@endif
