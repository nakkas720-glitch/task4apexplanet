function validateRegister(){
  var name = document.getElementById('name').value.trim();
  var email = document.getElementById('email').value.trim();
  var password = document.getElementById('password').value;
  var confirm = document.getElementById('confirm_password').value;
  var errs = [];
  if (!name) errs.push('Name required');
  if (!email || email.indexOf('@')===-1) errs.push('Valid email required');
  if (password.length < 6) errs.push('Password at least 6 chars');
  if (password !== confirm) errs.push('Passwords do not match');
  if (errs.length){ alert(errs.join('\n')); return false; }
  return true;
}

function validateLogin(){
  var email = document.getElementById('email').value.trim();
  var password = document.getElementById('password').value;
  if (!email || email.indexOf('@')===-1){ alert('Valid email required'); return false; }
  if (!password){ alert('Password required'); return false; }
  return true;
}
