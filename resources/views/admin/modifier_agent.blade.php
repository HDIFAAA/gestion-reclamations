<h1>Modifier un Agent</h1>

<form action="/agents/{{ $agent->user_id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom :</label>
    <input type="text" name="nom" value="{{ $agent->user->nom }}">

    <br><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" value="{{ $agent->user->prenom }}">

    <br><br>

    <label>Email :</label>
    <input type="email" name="email" value="{{ $agent->user->email }}">

    <br><br>

    <label>Spécialité :</label>
    <select name="specialite">
    @foreach($categories as $categorie)
        <option value="{{ $categorie->libelle }}"
            {{ $agent->specialite == $categorie->libelle ? 'selected' : '' }}>
            {{ $categorie->libelle }}
        </option>
    @endforeach
    </select>

    <br><br>

    <button type="submit">Enregistrer les modifications</button>
</form>