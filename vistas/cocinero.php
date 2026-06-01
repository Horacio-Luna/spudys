<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
verificarSesion('cocinero');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spudy's - Cocina</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo-area h1 {
            font-size: 22px;
        }

        .user-info {
            background: rgba(255,255,255,0.2);
            padding: 6px 18px;
            border-radius: 50px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 6px 18px;
            border-radius: 50px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 25px;
        }

        /* Comandas */
        .comandas-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .comanda-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            border-left: 5px solid #ff6b35;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .comanda-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .comanda-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff6b35;
        }

        .comanda-numero {
            font-size: 1.4em;
            font-weight: bold;
            color: #ff6b35;
        }

        .comanda-hora {
            color: #6c757d;
            font-size: 0.8em;
            background: #f8f9fa;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .comanda-detalle {
            margin: 15px 0;
        }

        .producto-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
        }

        .producto-nombre {
            font-weight: bold;
            font-size: 1.1em;
            color: #333;
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .producto-cantidad {
            background: #ff6b35;
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.8em;
        }

        .ingredientes-list {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #ddd;
        }

        .ingrediente-tag {
            display: inline-block;
            background: #e9ecef;
            color: #495057;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.75em;
            margin: 3px 4px 3px 0;
        }

        .ingrediente-cantidad {
            color: #ff6b35;
            font-weight: bold;
        }

        .btn-listo {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            margin-top: 15px;
            transition: 0.3s;
            font-size: 1em;
        }

        .btn-listo:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }

        .sin-pedidos {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 20px;
            color: #999;
            font-size: 1.1em;
        }

        .audio-alert {
            display: none;
        }

        /* Badge de estado */
        .estado-badge {
            display: inline-block;
            background: #ffc107;
            color: #333;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7em;
            font-weight: bold;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card h3 {
            font-size: 1.3em;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 8px;
            display: inline-block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .comandas-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-area">
            <div class="logo"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1>Spudy's - Cocina</h1>
        </div>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        </div>
        <a href="/Spudys/logout.php" class="logout-btn">Salir</a>
    </div>

    <div class="container">
        <div class="card">
            <h3>📋 Pedidos pendientes</h3>
            <div id="comandas-container" class="comandas-container">
                <div class="sin-pedidos">🔄 Cargando pedidos...</div>
            </div>
        </div>
    </div>

    <audio id="alert-sound" preload="auto">
        <source src="data:audio/wav;base64,U3RlYWx0aCBzb3VuZCBub3QgZGlzcG9uYWJsZQ==" type="audio/wav">
    </audio>

    <script>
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

    let ultimoId = 0;
    let audioReproducido = false;

    async function cargarComandas() {
        try {
            const url = `/Spudys/api/obtener_comandas.php${ultimoId ? '?ultimo_id=' + ultimoId : ''}`;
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
            const res = await fetch('/Spudys/api/obtener_comandas.php');
            const pedidos = await res.json();
            
            const container = document.getElementById('comandas-container');
            
            if (pedidos.length === 0) {
                container.innerHTML = '<div class="sin-pedidos">🍽️ No hay pedidos pendientes</div>';
                return;
            }
            
            container.innerHTML = '';
            
            for (const pedido of pedidos) {
                // Obtener detalles del pedido con ingredientes
                const detalleRes = await fetch(`/Spudys/api/obtener_detalle_pedido.php?id_pedido=${pedido.ID_pedido}`);
                const detalles = await detalleRes.json();
                
                let productosHtml = '';
                for (const det of detalles) {
                    // Obtener ingredientes del producto
                    const ingredientesRes = await fetch(`/Spudys/api/gestion_menu.php?accion=obtener&id=${det.ID_platillo || 1}`);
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
            const res = await fetch('/Spudys/api/actualizar_estado_pedido.php', {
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
    </script>
</body>
</html>