/* ==========================================================
   Fonctions interactives — JavaScript simple (cours chapitres 2 et 3)
   Utilise seulement : querySelector, addEventListener, if/else,
   boucles for, fonctions et fonctions fléchées.

   1. Afficher / masquer le mot de passe
   2. Compteur de caractères sous les champs avec maxlength
   3. Recherche en direct dans la liste des réclamations
   ========================================================== */

// defer n'est pas utilisé : le script est placé en bas de la page,
// donc le HTML est déjà chargé quand ce code s'exécute.
afficherMasquerMotDePasse();
compteurDeCaracteres();
rechercheReclamations();


/* 1. Ajoute un bouton « Afficher » à côté de chaque champ mot de passe. */
function afficherMasquerMotDePasse() {
    const champs = document.querySelectorAll('input[type=password]');

    for (let i = 0; i < champs.length; i++) {
        const champ = champs[i];

        // On crée un bouton avec JavaScript et on le place après le champ.
        const bouton = document.createElement('button');
        bouton.type = 'button';            // type=button : n'envoie pas le formulaire
        bouton.textContent = 'Afficher';
        bouton.className = 'btn btn-clair btn-petit bouton-oeil';
        champ.after(bouton);

        bouton.addEventListener('click', function () {
            if (champ.type === 'password') {
                champ.type = 'text';
                bouton.textContent = 'Masquer';
            } else {
                champ.type = 'password';
                bouton.textContent = 'Afficher';
            }
        });
    }
}


/* 2. Sous chaque champ qui a un maxlength, on affiche « 12 / 200 ». */
function compteurDeCaracteres() {
    const champs = document.querySelectorAll('input[maxlength], textarea[maxlength]');

    for (let i = 0; i < champs.length; i++) {
        const champ = champs[i];
        const max = champ.maxLength;

        const compteur = document.createElement('div');
        compteur.className = 'compteur';
        champ.after(compteur);

        // Fonction qui met à jour le texte du compteur.
        function mettreAJour() {
            const nombre = champ.value.length;
            compteur.textContent = nombre + ' / ' + max;

            // Au-delà de 90 % de la limite, le compteur devient rouge.
            if (nombre > max * 0.9) {
                compteur.classList.add('compteur-limite');
            } else {
                compteur.classList.remove('compteur-limite');
            }
        }

        champ.addEventListener('input', mettreAJour); // à chaque lettre tapée
        mettreAJour();                                // une première fois au chargement
    }
}


/* 3. Champ de recherche : cache les réclamations qui ne contiennent pas
      le texte tapé. On utilise style.display (et non hidden) pour ne pas
      gêner les boutons de filtre par statut de app.js. */
function rechercheReclamations() {
    const filtres = document.querySelector('.filtres');
    const cartes = document.querySelectorAll('[data-statut]');

    // Pas de liste de réclamations sur cette page : on ne fait rien.
    if (!filtres) {
        return;
    }

    const recherche = document.createElement('input');
    recherche.type = 'search';
    recherche.placeholder = 'Rechercher une réclamation…';
    recherche.className = 'recherche';
    filtres.before(recherche);

    recherche.addEventListener('input', function () {
        const texte = recherche.value.toLowerCase().trim();

        for (let i = 0; i < cartes.length; i++) {
            const contenu = cartes[i].textContent.toLowerCase();

            if (contenu.includes(texte)) {
                cartes[i].style.display = '';      // visible
            } else {
                cartes[i].style.display = 'none';  // caché
            }
        }
    });
}
