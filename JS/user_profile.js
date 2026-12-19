var buttons = document.querySelectorAll('.nav button[data-view]');
  var views   = document.querySelectorAll('.view');

  function show(name) {
    name = (name || 'profile').toLowerCase();
    if (!document.getElementById('view-' + name)) name = 'profile';
    views.forEach(function (v) { v.classList.toggle('active', v.id === 'view-' + name); });
    buttons.forEach(function (b) { b.classList.toggle('active', b.dataset.view.toLowerCase() === name); });
    history.replaceState(null, '', '#' + name);
  }

  buttons.forEach(function (b) {
    b.addEventListener('click', function () { show(b.dataset.view); });
  });

  show(location.hash.slice(1));