// Reloj en tiempo real
function actualizarReloj() {
    const ahora = new Date();
    const dia = String(ahora.getDate()).padStart(2, '0');
    const mes = String(ahora.getMonth() + 1).padStart(2, '0');
    const anio = ahora.getFullYear();
    const horas = String(ahora.getHours()).padStart(2, '0');
    const minutos = String(ahora.getMinutes()).padStart(2, '0');
    const segundos = String(ahora.getSeconds()).padStart(2, '0');

    const relojElement = document.querySelector('.user-info');
    if (relojElement) {
        relojElement.innerHTML = `<?= htmlspecialchars($_SESSION['usuario']['nombre']) ?> | 📅 ${dia}/${mes}/${anio} ${horas}:${minutos}:${segundos}`;
    }
}
actualizarReloj();
setInterval(actualizarReloj, 1000);