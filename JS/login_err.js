document.addEventListener('DOMContentLoaded', function () {
  const modalEl = document.getElementById('login-error-modal');
  if (!modalEl) return;

  const loginError = modalEl.dataset.loginError;
  if (!loginError) return;

  const titleEl = document.getElementById('login-error-title');
  if (titleEl) {
    titleEl.textContent = loginError;
  }

  if (typeof bootstrap !== 'undefined') {
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }
});