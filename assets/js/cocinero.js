let ultimoId = 0;
let audioReproducido = false;

async function cargarComandas() {
    try {
        const url = `../api/obtener_comandas.php${ultimoId ? '?ultimo_id=' + ultimoId : ''}`;
        const res = await fetch(url);
        const pedidos = await res.json();

        const container = document.getElementById('comandas-container');

        if (pedidos.length === 0 && !ultimoId) {
            container.innerHTML = '<div class="sin-pedidos">🍽️ No hay pedidos pendientes</div>';
            return;
        }

        // Si hay nuevos pedidos, actualizar
        if (pedidos.length > 0) {
            const nuevosIds = pedidos.map(p => p.ID_pedido);
            const maxId = Math.max(...nuevosIds);
            if (maxId > ultimoId) {
                ultimoId = maxId;
                // Reproducir sonido solo si hay nuevos pedidos
                const audio = document.getElementById('alert-sound');
                if (audio && !audioReproducido) {
                    audio.play().catch(e => console.log('Audio no soportado'));
                    audioReproducido = true;
                    setTimeout(() => { audioReproducido = false; }, 3000);
                }
                await cargarComandasFull();
            }
        }
    } catch (error) {
        console.error('Error cargando comandas:', error);
    }
}

async function cargarComandasFull() {
    try {
        const res = await fetch('../api/obtener_comandas.php');
        const pedidos = await res.json();

        const container = document.getElementById('comandas-container');

        if (pedidos.length === 0) {
            container.innerHTML = '<div class="sin-pedidos">🍽️ No hay pedidos pendientes</div>';
            return;
        }

        container.innerHTML = '';

        for (const pedido of pedidos) {
            // Obtener detalles del pedido con ingredientes
            const detalleRes = await fetch('../api/obtener_detalle_pedido.php?id_pedido=' + pedido.ID_pedido);
            const detalles = await detalleRes.json();

            let productosHtml = '';
            for (const det of detalles) {
                // Obtener ingredientes del producto
                const ingredientesRes = await fetch('../api/gestion_menu.php?accion=obtener&id=' + (det.ID_platillo || 1));
                let ingredientes = await ingredientesRes.json();

                let ingredientesHtml = '';
                if (ingredientes && ingredientes.length > 0 && ingredientes[0].ID_ingrediente) {
                    ingredientesHtml = '<div class="ingredientes-list"><strong>🥗 Ingredientes:</strong><br>';
                    ingredientes.forEach(ing => {
                        if (ing.ID_ingrediente) {
                            ingredientesHtml += `<span class="ingrediente-tag">${ing.ingrediente_nombre} <span class="ingrediente-cantidad">x${ing.cantidad_necesaria}</span></span>`;
                        }
                    });
                    ingredientesHtml += '</div>';
                } else {
                    ingredientesHtml = '<div class="ingredientes-list"><span style="color:#999;">📝 Sin ingredientes registrados</span></div>';
                }

                productosHtml += `
                        <div class="producto-item">
                            <div class="producto-nombre">
                                ${det.producto_nombre || det.Descripcion || 'Producto'}
                                <span class="producto-cantidad">x${det.Cantidad}</span>
                            </div>
                            ${ingredientesHtml}
                        </div>
                    `;
            }

            const card = document.createElement('div');
            card.className = 'comanda-card';
            card.innerHTML = `
                    <div class="comanda-header">
                        <div class="comanda-numero">🍔 Pedido #${pedido.ID_pedido}</div>
                        <div class="comanda-hora">🕐 ${new Date(pedido.Fecha_pedido).toLocaleTimeString()}</div>
                    </div>
                    <div class="comanda-detalle">
                        ${productosHtml || '<div class="producto-item">📝 Cargando detalles...</div>'}
                    </div>
                    <button class="btn-listo" onclick="marcarListo(${pedido.ID_pedido})">
                        ✅ Pedido Listo
                    </button>
                `;
            container.appendChild(card);
        }
    } catch (error) {
        console.error('Error:', error);
        const container = document.getElementById('comandas-container');
        container.innerHTML = '<div class="sin-pedidos">❌ Error cargando pedidos</div>';
    }
}

async function marcarListo(id) {
    try {
        const res = await fetch('../api/actualizar_estado_pedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_pedido: id, estado: 'L' })
        });
        const data = await res.json();

        if (data.exito) {
            // Reproducir sonido de confirmación
            const audio = document.getElementById('alert-sound');
            if (audio) {
                audio.play().catch(e => console.log('Audio no soportado'));
            }
            await cargarComandasFull();
        } else {
            alert('❌ Error: ' + (data.error || 'No se pudo actualizar'));
        }
    } catch (error) {
        alert('❌ Error al marcar como listo: ' + error.message);
    }
}

// Cargar comandas cada 3 segundos
cargarComandasFull();
setInterval(cargarComandas, 3000);
