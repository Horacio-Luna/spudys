let carrito = [];
let metodoSeleccionado = 'E';

function actualizarCantidadProducto(card, cambio) {
    const spanCantidad = card.querySelector('.cantidad-num');
    let cantidad = parseInt(spanCantidad.innerText);
    const nuevoValor = cantidad + cambio;
    if (nuevoValor < 0) return;
    spanCantidad.innerText = nuevoValor;

    const id = card.dataset.id;
    const nombre = card.dataset.nombre;
    const precio = parseFloat(card.dataset.precio);

    if (nuevoValor === 0) {
        carrito = carrito.filter(item => item.id !== id);
    } else {
        const existente = carrito.find(item => item.id === id);
        if (existente) {
            existente.cantidad = nuevoValor;
        } else {
            carrito.push({ id, nombre, precio, cantidad: nuevoValor });
        }
    }
    actualizarCarrito();
}

function actualizarCarrito() {
    const listaDiv = document.getElementById('lista-carrito');
    const totalSpan = document.getElementById('total-carrito');
    const qrMonto = document.getElementById('qr-monto');

    if (carrito.length === 0) {
        listaDiv.innerHTML = '<div class="carrito-vacio">📭 No hay productos agregados</div>';
        totalSpan.textContent = '0.00';
        if (qrMonto) qrMonto.textContent = '0.00';
        return;
    }

    let html = '';
    let total = 0;

    carrito.forEach(item => {
        total += item.precio * item.cantidad;
        html += `
            <div class="carrito-item">
                <div class="carrito-item-info">
                    <div class="carrito-item-nombre">${item.nombre}</div>
                    <div class="carrito-item-cantidad">Cantidad: ${item.cantidad}</div>
                </div>
                <div class="carrito-item-precio">$${(item.precio * item.cantidad).toFixed(2)}</div>
            </div>
        `;
    });

    listaDiv.innerHTML = html;
    totalSpan.textContent = total.toFixed(2);
    if (qrMonto) qrMonto.textContent = total.toFixed(2);

    // Actualizar cantidades en los productos
    document.querySelectorAll('.producto-card').forEach(card => {
        const id = card.dataset.id;
        const item = carrito.find(i => i.id === id);
        const cantidadSpan = card.querySelector('.cantidad-num');
        cantidadSpan.innerText = item ? item.cantidad : '0';
    });

    calcularVuelto();
}

function calcularVuelto() {
    const total = parseFloat(document.getElementById('total-carrito').innerText);
    const montoRecibido = parseFloat(document.getElementById('monto-recibido').value);

    if (metodoSeleccionado === 'E' && !isNaN(montoRecibido) && montoRecibido >= total && total > 0) {
        document.getElementById('vuelto-area').style.display = 'block';
        document.getElementById('vuelto').innerText = (montoRecibido - total).toFixed(2);
    } else {
        document.getElementById('vuelto-area').style.display = 'none';
    }
}

// Configurar eventos de productos
document.querySelectorAll('.producto-card').forEach(card => {
    const btnMenos = card.querySelector('[data-action="menos"]');
    const btnMas = card.querySelector('[data-action="mas"]');

    if (btnMenos) {
        btnMenos.addEventListener('click', (e) => {
            e.stopPropagation();
            e.preventDefault();
            actualizarCantidadProducto(card, -1);
        });
    }

    if (btnMas) {
        btnMas.addEventListener('click', (e) => {
            e.stopPropagation();
            e.preventDefault();
            actualizarCantidadProducto(card, 1);
        });
    }
});

// Métodos de pago
document.querySelectorAll('.metodo-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.metodo-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        metodoSeleccionado = btn.dataset.metodo;

        const efectivoArea = document.getElementById('efectivo-area');
        const qrArea = document.getElementById('qr-area');

        if (metodoSeleccionado === 'E') {
            efectivoArea.style.display = 'block';
            qrArea.style.display = 'none';
            calcularVuelto();
        } else if (metodoSeleccionado === 'Q') {
            efectivoArea.style.display = 'none';
            qrArea.style.display = 'block';
        }
    });
});

document.getElementById('monto-recibido')?.addEventListener('input', calcularVuelto);

// Pagar
document.getElementById('btn-pagar').addEventListener('click', async () => {
    if (carrito.length === 0) {
        alert('❌ Agrega productos al carrito primero');
        return;
    }

    const total = parseFloat(document.getElementById('total-carrito').innerText);

    // Validar pago en efectivo
    if (metodoSeleccionado === 'E') {
        const montoRecibido = parseFloat(document.getElementById('monto-recibido').value);
        if (isNaN(montoRecibido) || montoRecibido < total) {
            alert('❌ Monto insuficiente. Por favor ingresa el monto correcto');
            return;
        }
    }

    // Para QR, solo confirmar
    if (metodoSeleccionado === 'Q') {
        if (!confirm(`💰 Monto a pagar: $${total.toFixed(2)}\n\n📱 Escanea el código QR con Yape, Plin o tu banco.\n\n✅ Presiona OK después de realizar el pago.`)) {
            return;
        }
    }

    const btn = document.getElementById('btn-pagar');
    btn.disabled = true;
    btn.textContent = '⏳ Procesando pago...';

    try {
        const res = await fetch('../api/registrar_pedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                items: carrito,
                id_cliente: CONFIG_USUARIO.id,
                metodo_pago: metodoSeleccionado,
                total: total
            })
        });
        const data = await res.json();
        window.open(
                `../api/factura.php?id=${data.id_pedido}`,
                '_blank'
            );

        if (data.exito) {
            document.getElementById('mensaje-pedido').innerHTML = `
                    <div class="alert-success">
                        ✅ <strong>¡Pedido realizado con éxito!</strong><br>
                        📝 N° pedido: #${data.id_pedido}<br>
                        💰 Total pagado: $${data.total}<br>
                        🍔 Tu pedido ya está en la cocina. ¡En breve lo recibirás!
                    </div>
                `;
            carrito = [];
            actualizarCarrito();
            document.getElementById('monto-recibido').value = '';

            // Volver a mostrar efectivo por defecto después del pago
            document.getElementById('qr-area').style.display = 'none';
            document.getElementById('efectivo-area').style.display = 'block';
            document.querySelector('[data-metodo="E"]').classList.add('selected');
            document.querySelector('[data-metodo="Q"]').classList.remove('selected');
            metodoSeleccionado = 'E';

            setTimeout(() => {
                document.getElementById('mensaje-pedido').innerHTML = '';
            }, 5000);
        } else {
            alert('❌ Error al procesar: ' + data.error);
        }
    } catch (error) {
        alert('❌ Error de conexión: ' + error.message);
    } finally {
        btn.disabled = false;
        btn.textContent = '✅ Pagar y Enviar a Cocina';
    }
});

// Función encargada de alternar de forma limpia las pestañas
    function mostrarTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        const tabSeleccionada = document.getElementById(tabId);
        if (tabSeleccionada) {
            tabSeleccionada.classList.add('active');
        }
    }
//Ver historial de pedidos
async function cargarHistorialPedidos() {

    const res = await fetch('../api/obtener_pedidos_cliente.php');

    const pedidos = await res.json();

    let html = '';

    pedidos.forEach(pedido => {

        html += `
        <tr>
            <td>${pedido.ID_pedido}</td>
            <td>${pedido.Fecha_pedido}</td>
            <td>Bs ${pedido.Total}</td>
            <td>${pedido.Estado}</td>
            <td>
                <a href="../api/factura.php?id=${pedido.ID_pedido}"
                   target="_blank">
                   🧾 Ver Factura
                </a>
            </td>
        </tr>
        `;
    });

    document.getElementById('tabla-pedidos').innerHTML = html;
}
// Seleccionar efectivo por defecto
document.querySelector('[data-metodo="E"]').classList.add('selected');
document.getElementById('efectivo-area').style.display = 'block';
document.addEventListener('DOMContentLoaded', () => {
    cargarHistorialPedidos();
});