document.getElementById('login-form').addEventListener('submit', async function (e) {
  e.preventDefault();
  var msg = document.getElementById('login-msg');
  msg.textContent = '';
  try {
    var res  = await fetch('login.php', { method: 'POST', body: new FormData(this) });
    var data = await res.json();
    if (data.ok) location.href = 'CtrlA-main.html';
    else msg.textContent = data.message;
  } catch (err) {
    msg.textContent = 'Could not reach the server. Is XAMPP running?';
  }
});