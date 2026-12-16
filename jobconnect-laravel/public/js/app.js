document.addEventListener('DOMContentLoaded', () => {
  const mobileMenuBtn = document.querySelector('[data-action="mobile-menu"]');
  const mainNav = document.querySelector('.main-nav');

  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      const isOpen = mainNav.classList.toggle('is-open');
      mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  const accountTrigger = document.querySelector('[data-action="account-menu"]');
  const accountMenu = document.querySelector('[data-account-menu]');

  if (accountTrigger && accountMenu) {
    accountTrigger.addEventListener('click', (event) => {
      event.stopPropagation();
      const hidden = accountMenu.classList.toggle('hidden');
      accountTrigger.setAttribute('aria-expanded', hidden ? 'false' : 'true');
    });
  }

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

  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const targetId = trigger.getAttribute('data-open-modal');
      const modal = document.getElementById(targetId);
      if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  document.querySelectorAll('[data-action="close-modal"]').forEach((button) => {
    button.addEventListener('click', () => {
      const modal = button.closest('.modal-backdrop');
      if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  });

  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (event) => {
      if (event.target === backdrop) {
        backdrop.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop:not(.hidden)').forEach((modal) => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      });
    }
  });

  document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('submit', (event) => {
      const message = element.getAttribute('data-confirm');
      if (message && !window.confirm(message)) {
        event.preventDefault();
      }
    });

    if (element.tagName !== 'FORM') {
      element.addEventListener('click', (event) => {
        const message = element.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
          event.preventDefault();
        }
      });
    }
  });

  document.querySelectorAll('input[type="file"][data-max-mb]').forEach((input) => {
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

  document.querySelectorAll('.toast[data-auto-dismiss]').forEach((toastNode) => {
    requestAnimationFrame(() => toastNode.classList.add('is-visible'));
    setTimeout(() => {
      toastNode.classList.remove('is-visible');
      setTimeout(() => toastNode.remove(), 250);
    }, 3500);
  });
});
