const botoncerrar = document.getElementById('cerrar-sesion');
botoncerrar.addEventListener('click', function (event) {
    // Lógica para cerrar sesión
    if (window.location.pathname.endsWith('cliente.php')) {
        const confirmar = confirm('¿Estás seguro de que deseas cerrar sesión?');
        if (!confirmar) {
            event.preventDefault(); // Evita que se ejecute el enlace si el usuario cancela
        } else {
            alert('¡Has cerrado sesión exitosamente!');
            // Redirigir al login
            window.location.href = '../vistas/login.php';
        }
    } else {
        const afirmar = confirm('¿Estás seguro de que deseas salir?');
        if (!afirmar) {
            event.preventDefault(); // Evita que se ejecute el enlace si el usuario cancela
        } else {
            alert('¡Has cerrado sesión exitosamente!');
            // Redirigir al login
            window.location.href = '../vistas/login.php';
        }
    }
});