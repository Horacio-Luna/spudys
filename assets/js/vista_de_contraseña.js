const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.querySelector('input[name="password"]');

togglePassword.addEventListener('click', () => {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
});
const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
const confirmInput = document.querySelector('input[name="confirm_password"]');
    
    toggleConfirmPassword.addEventListener('click', () => {
        const type = confirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmInput.setAttribute('type', type);
        toggleConfirmPassword.textContent = type === 'password' ? '👁️' : '🙈';
    });