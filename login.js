document.getElementById('login-form').addEventListener('submit', async function (e) {
  e.preventDefault();
  var msg = document.getElementById('login-msg');
  msg.textContent = '';

  var text;
  try {
    var res = await fetch('login.php', { method: 'POST', body: new FormData(this) });
    text = await res.text();
  } catch (err) {
    msg.textContent = 'Network problem: ' + err.message + ' (is the address bar http://localhost/...?)';
    return;
  }

  var data;
  try {
    data = JSON.parse(text);
  } catch (err) {
    console.log('login.php returned:', text);
    msg.textContent = 'login.php sent something that is not JSON: ' + text.replace(/<[^>]*>/g, ' ').trim().slice(0, 200);
    return;
  }

  if (data.ok) location.href = 'CtrlA-main.html';
  else msg.textContent = data.message;
});