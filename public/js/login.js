const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

togglePassword.addEventListener('click', function () {
    const hidden = passwordInput.type === 'password';
    passwordInput.type = hidden ? 'text' : 'password';
    togglePassword.textContent = hidden ? 'Sembunyikan' : 'Lihat';
    togglePassword.setAttribute(
        'aria-label',
        hidden ? 'Sembunyikan password' : 'Tampilkan password'
    );
});

document.querySelectorAll('.demo-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('email').value = this.dataset.email;

        document.querySelectorAll('.demo-btn').forEach(function (item) {
            item.classList.remove('active');
        });

        this.classList.add('active');
        document.getElementById('password').focus();
    });
});