document.addEventListener('DOMContentLoaded', function () {
  const modalEl = document.getElementById('order-success-modal');
  if (!modalEl) return;

  const orderSuccess = modalEl.dataset.orderSuccess;
  if (!orderSuccess) return;

  const titleEl = document.getElementById('order-success-title');
  if (titleEl) {
    titleEl.textContent = orderSuccess;
  }

  if (typeof bootstrap !== 'undefined') {
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }
});