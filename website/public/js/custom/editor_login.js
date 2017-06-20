var register_view = document.getElementById('register-login-wrapper');
var login_view = document.getElementById('login-login-wrapper');

function swap_view_register() {
    register_view.style.display = 'flex';
    login_view.style.display = 'none'
}

function swap_view_login() {
    register_view.style.display = 'none';
    login_view.style.display = 'flex';
}