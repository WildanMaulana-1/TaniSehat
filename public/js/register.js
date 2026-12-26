
document.querySelectorAll('.toggle-password').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);

        if (!input) {
            return;
        }

        const hidden = input.type === 'password';

        input.type = hidden ? 'text' : 'password';
        this.textContent = hidden ? 'Sembunyikan' : 'Lihat';
        this.setAttribute(
            'aria-label',
            hidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
});
