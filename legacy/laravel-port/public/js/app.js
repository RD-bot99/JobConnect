// Initialise les interactions communes aux pages publiques, candidat, recruteur et administration.
document.addEventListener('DOMContentLoaded', () => {
  const mobileMenuBtn = document.querySelector('[data-action="mobile-menu"]');
  const mainNav = document.querySelector('.main-nav');

  if (mobileMenuBtn && mainNav) {
    // Ouvre ou replie la navigation mobile des en-têtes définis dans les layouts.
    mobileMenuBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      const isOpen = mainNav.classList.toggle('is-open');
      mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  const accountTrigger = document.querySelector('[data-action="account-menu"]');
  const accountMenu = document.querySelector('[data-account-menu]');

  if (accountTrigger && accountMenu) {
    // Affiche ou masque le menu du compte présent dans les en-têtes authentifiés.
    accountTrigger.addEventListener('click', (event) => {
      event.stopPropagation();
      const hidden = accountMenu.classList.toggle('hidden');
      accountTrigger.setAttribute('aria-expanded', hidden ? 'false' : 'true');
    });
  }

  // Referme les menus du compte ou de navigation lorsque l’utilisateur clique à l’extérieur.
  document.addEventListener('click', (event) => {
    if (accountMenu && !accountMenu.classList.contains('hidden')) {
      if (!event.target.closest('[data-account-menu]') && !event.target.closest('[data-action="account-menu"]')) {
        accountMenu.classList.add('hidden');
        accountTrigger?.setAttribute('aria-expanded', 'false');
      }
    }

    if (mainNav && mainNav.classList.contains('is-open')) {
      if (!event.target.closest('.main-nav') && !event.target.closest('[data-action="mobile-menu"]')) {
        mainNav.classList.remove('is-open');
        mobileMenuBtn?.setAttribute('aria-expanded', 'false');
      }
    }
  });

  // Relie les boutons data-open-modal, notamment « Postuler » de la fiche d’offre, à leur fenêtre modale.
  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    // Affiche la modale ciblée et empêche le défilement de la page en arrière-plan.
    trigger.addEventListener('click', () => {
      const targetId = trigger.getAttribute('data-open-modal');
      const modal = document.getElementById(targetId);
      if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  // Branche les boutons de fermeture utilisés dans les fenêtres modales, dont celle de candidature.
  document.querySelectorAll('[data-action="close-modal"]').forEach((button) => {
    // Ferme la fenêtre modale par son bouton et rétablit le défilement de la page.
    button.addEventListener('click', () => {
      const modal = button.closest('.modal-backdrop');
      if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  });

  // Permet de fermer une modale en cliquant sur son fond, hors du panneau de contenu.
  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (event) => {
      if (event.target === backdrop) {
        backdrop.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  });

  // Ferme toute modale ouverte lorsque l’utilisateur appuie sur Échap.
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop:not(.hidden)').forEach((modal) => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      });
    }
  });

  // Ajoute une confirmation native aux formulaires et commandes marqués data-confirm.
  document.querySelectorAll('[data-confirm]').forEach((element) => {
    // Interrompt l’envoi du formulaire si l’utilisateur annule la confirmation.
    element.addEventListener('submit', (event) => {
      const message = element.getAttribute('data-confirm');
      if (message && !window.confirm(message)) {
        event.preventDefault();
      }
    });

    if (element.tagName !== 'FORM') {
      // Applique la même confirmation aux boutons/liens d’action, par exemple la suppression d’une offre.
      element.addEventListener('click', (event) => {
        const message = element.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
          event.preventDefault();
        }
      });
    }
  });

  // Vérifie les fichiers CV choisis dans le formulaire de candidature de la fiche d’offre.
  document.querySelectorAll('input[type="file"][data-max-mb]').forEach((input) => {
    // Affiche une erreur et réinitialise le champ si le fichier n’est pas un PDF ou dépasse la limite.
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      const maxMb = Number(input.getAttribute('data-max-mb') || '5');
      const feedback = input.closest('form')?.querySelector('[data-file-feedback]');
      if (!file) {
        if (feedback) feedback.textContent = '';
        return;
      }

      const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
      if (!isPdf) {
        if (feedback) feedback.textContent = 'Le fichier sélectionné doit être au format PDF.';
        input.value = '';
        return;
      }

      if (file.size > maxMb * 1024 * 1024) {
        if (feedback) feedback.textContent = `Le fichier dépasse la limite autorisée de ${maxMb} Mo.`;
        input.value = '';
        return;
      }

      if (feedback) feedback.textContent = '';
    });
  });

  // Anime puis retire les messages flash de l’interface (succès/erreur, notamment après connexion) du layout de base.
  document.querySelectorAll('.toast[data-auto-dismiss]').forEach((toastNode) => {
    // Rend la notification visible après son insertion dans la page.
    requestAnimationFrame(() => toastNode.classList.add('is-visible'));
    // Masque la notification après quelques secondes, puis la retire du document.
    setTimeout(() => {
      toastNode.classList.remove('is-visible');
      // Retire du DOM la notification après la fin de son animation de masquage.
      setTimeout(() => toastNode.remove(), 250);
    }, 3500);
  });
});
