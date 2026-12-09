<div>
   @if(session('success'))
      <p style="color: green;">
         {{ session('success') }}
      </p>
   @endif
   <a href="/agents/create">
      <input type="button" value="Créer un Agent">
   </a>
   <a href="/agents"> <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
      <input type="button" value="Voir les Agents">
   </a>
   <a href="/categories">
    <input type="button" value="Gestion des catégories">
</a>
</div>
