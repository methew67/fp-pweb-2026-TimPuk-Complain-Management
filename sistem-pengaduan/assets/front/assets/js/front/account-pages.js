(() => {
  'use strict';

  // These pages are a static frontend. Never send credentials or claim delivery.
  const messages = {
    login: 'Sign in is unavailable in this preview. Your details have not been sent.',
    signup: 'Account creation is unavailable in this preview. Your details have not been sent or saved.',
    contact: 'Your message has not been sent. Message delivery is unavailable in this preview; you can keep editing it here.',
    profile: 'Your changes have not been saved. Account updates are unavailable in this preview.',
    recovery: 'A reset email has not been sent. Password recovery is unavailable in this preview.'
  };
  function showFeedback(form, text) {
    const feedback = form.querySelector('[data-form-feedback]');
    if (!feedback) return;
    feedback.hidden = false;
    feedback.textContent = text;
  }

  document.querySelectorAll('[data-account-form]').forEach((form) => {
    const password = form.querySelector('#profile-password');
    const confirmation = form.querySelector('#profile-confirmPassword');
    if (password && confirmation) {
      const validate = () => confirmation.setCustomValidity(
        password.value !== confirmation.value ? 'Enter the same password in both fields.' : ''
      );
      password.addEventListener('input', validate);
      confirmation.addEventListener('input', validate);
    }
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      showFeedback(form, messages[form.dataset.accountForm]);
    });
    form.querySelectorAll('[data-enable-submit]').forEach((button) => { button.disabled = false; });
    form.querySelectorAll('[data-social-provider]').forEach((button) => {
      button.addEventListener('click', () => {
        showFeedback(form, button.dataset.socialProvider + ' sign in is unavailable in this preview. No account has been connected.');
      });
    });
    form.addEventListener('reset', () => {
      const feedback = form.querySelector('[data-form-feedback]');
      if (feedback) { feedback.hidden = true; feedback.textContent = ''; }
      confirmation?.setCustomValidity('');
    });
  });

  document.querySelectorAll('[data-account-dialog]').forEach((opener) => {
    const dialog = document.getElementById(opener.dataset.accountDialog);
    if (!dialog) return;
    opener.addEventListener('click', () => {
      dialog.showModal();
      document.body.classList.add('dialog-open');
    });
    dialog.querySelector('[data-close-dialog]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
      if (event.target !== dialog) return;
      const bounds = dialog.getBoundingClientRect();
      if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
    });
    dialog.addEventListener('close', () => {
      document.body.classList.remove('dialog-open');
      opener.focus();
    });
  });
})();
