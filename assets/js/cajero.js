let carrito = [];

function actualizarCarrito() {
    const listaDiv = document.getElementById('lista-carrito');
    const totalSpan = document.getElementById('total-carrito');

    if (carrito.length === 0) {
        listaDiv.innerHTML = '<div class="carrito-vacio">📭 No hay productos agregados</div>';
        totalSpan.textContent = '0.00';
        return;
    }

    let html = '';
    let total = 0;

    carrito.forEach((item, idx) => {
        total += item.precio * item.cantidad;
        html += `
                <div class="carrito-item">
                    <div class="carrito-item-info">
                        <div class="carrito-item-nombre">${item.nombre}</div>
                        <div class="carrito-item-cantidad">Cantidad: ${item.cantidad}</div>
                    </div>
                    <div class="carrito-item-precio">$${(item.precio * item.cantidad).toFixed(2)}</div>
                    <button class="btn-eliminar" data-idx="${idx}" style="background:#dc3545; color:white; border:none; border-radius:8px; padding:5px 10px; margin-left:10px; cursor:pointer;">🗑️</button>
                </div>
            `;
    });

    listaDiv.innerHTML = html;
    totalSpan.textContent = total.toFixed(2);
    calcularVuelto();

    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const idx = parseInt(btn.dataset.idx);
            carrito.splice(idx, 1);
            actualizarCarrito();
        });
    });
}

function calcularVuelto() {
    const metodo = document.getElementById('metodo-pago').value;
    const total = parseFloat(document.getElementById('total-carrito').innerText);
    const montoRecibido = parseFloat(document.getElementById('monto-recibido').value);

    if (metodo === 'E' && !isNaN(montoRecibido) && montoRecibido >= total && total > 0) {
        document.getElementById('vuelto-div').style.display = 'block';
        document.getElementById('vuelto').innerText = (montoRecibido - total).toFixed(2);
    } else {
        document.getElementById('vuelto-div').style.display = 'none';
    }
}

// Agregar productos
document.querySelectorAll('.producto-card').forEach(card => {
    const btnAgregar = card.querySelector('.btn-agregar');
    btnAgregar.addEventListener('click', (e) => {
        e.stopPropagation();
        const id = card.dataset.id;
        const nombre = card.dataset.nombre;
        const precio = parseFloat(card.dataset.precio);

        const existente = carrito.find(item => item.id === id);
        if (existente) {
            existente.cantidad++;
        } else {
            carrito.push({ id, nombre, precio, cantidad: 1 });
        }
        actualizarCarrito();
    });

    // También se puede hacer clic en toda la tarjeta
    card.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-agregar')) return;
        btnAgregar.click();
    });
});

// Eventos de pago
document.getElementById('metodo-pago').addEventListener('change', (e) => {
    const efectivoGroup = document.getElementById('efectivo-group');
    if (e.target.value === 'E') {
        efectivoGroup.style.display = 'block';
        calcularVuelto();
    } else {
        efectivoGroup.style.display = 'none';
        document.getElementById('vuelto-div').style.display = 'none';
    }
});

document.getElementById('monto-recibido').addEventListener('input', calcularVuelto);

// Procesar pago
document.getElementById('procesar-pago').addEventListener('click', async () => {
    if (carrito.length === 0) {
        alert('❌ Agrega productos al pedido');
        return;
    }

    const total = parseFloat(document.getElementById('total-carrito').innerText);
    const metodo = document.getElementById('metodo-pago').value;
    const montoRecibido = parseFloat(document.getElementById('monto-recibido').value);

    if (metodo === 'E' && (isNaN(montoRecibido) || montoRecibido < total)) {
        alert('❌ Monto insuficiente');
        return;
    }

    let clienteId = document.getElementById('cliente-select').value;

    if (clienteId === 'nuevo') {
        const nombre = prompt('Nombre del cliente:');
        const apellido = prompt('Apellido:');
        const telefono = prompt('Teléfono (opcional):');
        if (!nombre || !apellido) {
            alert('Datos de cliente requeridos');
            return;
        }

        const resCliente = await fetch('../api/registrar_cliente.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                nombre, apellido, telefono: telefono || '',
                correo: `${nombre.toLowerCase()}${Date.now()}@temp.com`,
                contrasenia: 'temp123'
            })
        });
        const dataCliente = await resCliente.json();
        clienteId = dataCliente.id_cliente;
    }

    const btn = document.getElementById('procesar-pago');
    btn.disabled = true;
    btn.textContent = '⏳ Procesando...';

    try {
        const res = await fetch('../api/registrar_pedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                items: carrito,
                id_cliente: clienteId,
                id_cajero: CONFIG_USUARIO.id,
                total: total,
                metodo_pago: metodo,
                monto_recibido: montoRecibido
            })
        });
        const data = await res.json();

        if (data.exito) {
            alert(`✅ Pedido #${data.id_pedido} pagado y enviado a cocina\n💰 Total: $${data.total}\n${metodo === 'E' ? '💵 Vuelto: $' + (montoRecibido - total).toFixed(2) : '💳 Pago con tarjeta'}`);
            carrito = [];
            actualizarCarrito();
            document.getElementById('monto-recibido').value = '';
            document.getElementById('cliente-select').value = '';
        } else {
            alert('❌ Error: ' + data.error);
        }
    } catch (error) {
        alert('❌ Error de conexión: ' + error.message);
    } finally {
        btn.disabled = false;
        btn.textContent = '✅ Cobrar y enviar a cocina';
    }
});

// Cerrar caja
document.getElementById('btn-cerrar-caja').addEventListener('click', async () => {
    if (!confirm('¿Estás seguro de cerrar la caja? Se generará un reporte del día.')) return;

    const res = await fetch('../api/cerrar_caja.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            id_cajero: CONFIG_USUARIO.id,
            monto_inicial: 0,
            monto_final: 0
        })
    });
    const data = await res.json();
    if (data.exito) {
        alert(`🔒 CIERRE DE CAJA\n💰 Total ventas hoy: $${data.resumen?.total_ventas || 0}\n📊 Pedidos: ${data.resumen?.total_pedidos || 0}\n💵 Efectivo: $${data.resumen?.efectivo || 0}\n💳 Tarjeta: $${data.resumen?.tarjeta || 0}\n 📱 QR: $${data.resumen?.qr || 0}`);
    } else {
        alert('Error al cerrar caja: ' + (data.error || 'desconocido'));
    }
});
//Carga de reportes de cierre de caja pestaña reportes
// Función encargada de alternar las pestañas
    function mostrarTab(tabId) {
        // Remueve la clase 'active' de todas las pestañas
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Añade la clase 'active' a la pestaña seleccionada
        const tabSeleccionada = document.getElementById(tabId);
        if (tabSeleccionada) {
            tabSeleccionada.classList.add('active');
        }
    }
//Mostrar los cierres de caja en la pestaña reportes
async function cargarCierres() {

    const respuesta = await fetch(
        '../api/obtener_cierres.php'
    );

    const cierres = await respuesta.json();

    console.log(cierres);

    let html = '';

    cierres.forEach(cierre => {

        html += `
        <tr>
            <td>${cierre.Fecha}</td>
            <td>Bs ${cierre.Total_ventas}</td>
            <td>${cierre.Cantidad_pedidos}</td>

            <td>
                <a href="../api/imprimir_cierre.php?id=${cierre.ID_cierre}"
                   target="_blank">
                    🖨️ Imprimir
                </a>
            </td>
        </tr>
        `;
    });

    document.getElementById('lista-cierres').innerHTML = html;
}
document.addEventListener('DOMContentLoaded', () => {
    cargarCierres();
});