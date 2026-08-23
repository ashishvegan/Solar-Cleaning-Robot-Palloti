// Copy Code
// script.js - small UI helpers

// Toggle password on login page
document.addEventListener('click', function(e){
  if (e.target && e.target.id === 'togglePassword') {
    const pwd = document.getElementById('password');
    if (!pwd) return;
    if (pwd.type === 'password') { pwd.type = 'text'; e.target.textContent = 'Hide'; }
    else { pwd.type = 'password'; e.target.textContent = 'Show'; }
  }
  if (e.target && e.target.id === 'togglePasswordReg') {
    const pwd = document.getElementById('password_reg');
    if (!pwd) return;
    if (pwd.type === 'password') { pwd.type = 'text'; e.target.textContent = 'Hide'; }
    else { pwd.type = 'password'; e.target.textContent = 'Show'; }
  }
});
