/*from bootsrap*/
document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
  var input = document.getElementById(btn.getAttribute('aria-controls'));
  btn.hidden = false;
  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
  });
});
document.querySelectorAll('form[data-signup]').forEach(function (form) {
  var status = form.querySelector('[data-status]');
  form.noValidate = true;
  function check(input) {
    var v = input.validity, msg = v.valid ? '' : v.valueMissing ? input.dataset.missing : (input.dataset.bad || input.validationMessage);
    var out = document.getElementById(input.id + '-err');
    input.classList.toggle('is-invalid', !!msg);
    if (msg) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
    if (out) out.textContent = msg;
    return !msg;
  }
  form.addEventListener('submit', function (e) {
    var bad = Array.prototype.filter.call(form.querySelectorAll('[required]'), function (f) { return !check(f); });
    status.textContent = '';
    if (bad.length) { e.preventDefault(); bad[0].focus(); return; }
  });
});