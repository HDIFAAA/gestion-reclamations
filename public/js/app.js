/* ==========================================================
   Gestion des réclamations — comportement côté navigateur
   JavaScript « vanilla » (sans bibliothèque), 4 fonctions :
     1. demander une confirmation avant une action destructive
     2. valider le formulaire d'inscription / de création d'agent
     3. filtrer les réclamations par statut sans recharger la page
     4. éviter le double envoi des formulaires + masquer les messages
   ========================================================== */

document.addEventListener('DOMContentLoaded', () => {
    confirmations();
    validationMotDePasse();
    filtreReclamations();
    protectionDoubleEnvoi();
    masquerMessages();
});

/* 1. <form data-confirm="Texte"> : on demande confirmation avant l'envoi. */
function confirmations() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
}

/* 2. Vérifie côté client que le mot de passe fait 8 caractères et que la
      confirmation est identique. (Le serveur revérifie toujours : cette
      validation sert seulement à gagner du temps pour l'utilisateur.) */
function validationMotDePasse() {
    document.querySelectorAll('form[data-valider-mdp]').forEach((form) => {
        const mdp = form.querySelector('[name=mot_de_passe]');
        const confirmation = form.querySelector('[name=mot_de_passe_confirmation]');
        const erreur = form.querySelector('[data-erreur-mdp]');

        const verifier = () => {
            let message = '';
            if (mdp.value && mdp.value.length < 8) {
                message = 'Le mot de passe doit contenir au moins 8 caractères.';
            } else if (confirmation.value && mdp.value !== confirmation.value) {
                message = 'Les deux mots de passe ne correspondent pas.';
            }
            erreur.textContent = message;
            return message === '';
        };

        mdp.addEventListener('input', verifier);
        confirmation.addEventListener('input', verifier);
        form.addEventListener('submit', (e) => {
            if (!verifier()) {
                e.preventDefault();
            }
        });
    });
}

/* 3. Boutons de filtre : chaque carte porte data-statut="en_cours", etc. */
function filtreReclamations() {
    const boutons = document.querySelectorAll('[data-filtre]');
    const cartes = document.querySelectorAll('[data-statut]');
    const vide = document.querySelector('[data-aucun-resultat]');

    boutons.forEach((bouton) => {
        bouton.addEventListener('click', () => {
            const filtre = bouton.dataset.filtre;
            let visibles = 0;

            boutons.forEach((b) => b.classList.toggle('actif', b === bouton));
            cartes.forEach((carte) => {
                const afficher = filtre === 'tous' || carte.dataset.statut === filtre;
                carte.hidden = !afficher;
                if (afficher) visibles++;
            });
            if (vide) vide.hidden = visibles > 0;
        });
    });
}

/* 4a. Désactive le bouton après le premier clic (évite les doublons). */
function protectionDoubleEnvoi() {
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const bouton = form.querySelector('button[type=submit]');
            if (bouton) {
                // setTimeout : on désactive APRÈS le départ du formulaire.
                setTimeout(() => (bouton.disabled = true), 0);
            }
        });
    });
}

/* 4b. Les messages de succès disparaissent après 5 secondes. */
function masquerMessages() {
    document.querySelectorAll('.message-succes').forEach((message) => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 400);
        }, 5000);
    });
}
