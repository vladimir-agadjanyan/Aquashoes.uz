const passwordToggle = document.querySelector('.login-page__password-toggle');

if (passwordToggle) {
    passwordToggle.addEventListener('click', () => {
        const input = document.querySelector('#password');
        const icon = passwordToggle.querySelector('i');

        if (!input || !icon) {
            return;
        }

        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';

        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    });
}