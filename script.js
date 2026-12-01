
document.addEventListener('DOMContentLoaded', function () {

    // Show and hide passwords
    const toggleButtons = document.querySelectorAll('.toggle-password');

    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            const targetId = button.dataset.target;
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                button.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                button.textContent = 'Show';
            }
        });
    });

    // Registration password confirmation
    const registerForm = document.getElementById('registerForm');

    if (registerForm) {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const message = document.getElementById('passwordMessage');

        function checkPasswords() {
            if (confirmPassword.value === '') {
                message.textContent = '';
                confirmPassword.setCustomValidity('');
                return;
            }

            if (password.value !== confirmPassword.value) {
                message.textContent = 'Passwords do not match.';
                confirmPassword.setCustomValidity('Passwords do not match.');
            } else {
                message.textContent = 'Passwords match.';
                message.style.color = '#16a34a';
                confirmPassword.setCustomValidity('');
            }

            if (password.value !== confirmPassword.value) {
                message.style.color = '#dc2626';
            }
        }

        password.addEventListener('input', checkPasswords);
        confirmPassword.addEventListener('input', checkPasswords);

        registerForm.addEventListener('submit', function (event) {
            checkPasswords();

            if (!registerForm.checkValidity()) {
                event.preventDefault();
                registerForm.reportValidity();
            }
        });
    }
});