const formLogin = document.getElementById('form-login');
const formRegister = document.getElementById('form-register');
const goRegister = document.getElementById('go-register');
const goLogin = document.getElementById('go-login');

function showLogin() {
  formLogin.style.display = '';
  formRegister.style.display = 'none';
}
function showRegister() {
  formRegister.style.display = '';
  formLogin.style.display = 'none';
}

goRegister?.addEventListener('click', (e) => { e.preventDefault(); showRegister(); });
goLogin?.addEventListener('click', (e) => { e.preventDefault(); showLogin(); });