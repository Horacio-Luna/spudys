<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
verificarSesion('cajero');

$productos = obtenerProductos($pdo);
$clientes = obtenerClientes($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spudy's - Cajero</title>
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
            max-width: 1600px;
            margin: 0 auto;
            padding: 25px;
        }

        /* Layout */
        .layout-cajero {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .panel-productos {
            flex: 2;
            min-width: 300px;
        }

        .panel-carrito {
            flex: 1;
            min-width: 320px;
            background: white;
            border-radius: 20px;
            padding: 20px;
            position: sticky;
            top: 20px;
            height: fit-content;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* Cards de productos */
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .producto-card {
            background: white;
            border-radius: 16px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .producto-card:hover {
            transform: translateY(-5px);
            border-color: #ff6b35;
            box-shadow: 0 8px 20px rgba(255,107,53,0.2);
        }

        .producto-imagen {
            width: 100%;
            height: 120px;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 12px;
            background: #f8f9fa;
        }

        .producto-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .producto-nombre {
            font-weight: bold;
            font-size: 1.1em;
            margin-bottom: 5px;
            color: #333;
        }

        .producto-precio {
            color: #ff6b35;
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .btn-agregar {
            background: #ff6b35;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
            width: 100%;
        }

        .btn-agregar:hover {
            background: #e55a2b;
            transform: scale(1.02);
        }

        /* Carrito */
        .panel-carrito h3 {
            font-size: 1.4em;
            margin-bottom: 15px;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 8px;
            display: inline-block;
        }

        .carrito-vacio {
            text-align: center;
            padding: 30px;
            color: #999;
        }

        .carrito-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .carrito-item-info {
            flex: 2;
        }

        .carrito-item-nombre {
            font-weight: bold;
        }

        .carrito-item-cantidad {
            font-size: 0.85em;
            color: #666;
        }

        .carrito-item-precio {
            font-weight: bold;
            color: #ff6b35;
        }

        .total-caja {
            font-size: 1.6em;
            font-weight: bold;
            text-align: right;
            margin: 15px 0;
            padding: 12px;
            background: #fff3e8;
            border-radius: 12px;
            color: #ff6b35;
        }

        /* Formulario */
        .input-group {
            margin: 15px 0;
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        .input-group select, .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1em;
            transition: 0.2s;
        }

        .input-group select:focus, .input-group input:focus {
            border-color: #ff6b35;
            outline: none;
        }

        .vuelto {
            font-size: 1.2em;
            color: #28a745;
            font-weight: bold;
            margin-top: 8px;
        }

        .btn-pagar {
            width: 100%;
            padding: 14px;
            font-size: 1.1em;
            margin-top: 15px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-pagar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }

        .btn-pagar:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cerrar-caja {
            background: #dc3545;
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cerrar-caja:hover {
            background: #c82333;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .productos-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 12px;
            }
            
            .panel-carrito {
                position: static;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-area">
            <div class="logo"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1>Spudy's - Cajero</h1>
        </div>
        <div class="user-info">
            👋 <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>  
        </div>
        <a href="/Spudys/logout.php" class="logout-btn">Salir</a>
    </div>

    <div class="container">
        <div class="layout-cajero">
            <!-- Panel de productos -->
            <div class="panel-productos card">
                <h3>🍔 Menú de Productos</h3>
                <div class="productos-grid" id="productos-container">
                    <?php foreach ($productos as $p): ?>
                        <div class="producto-card" data-id="<?= $p['ID_platillo'] ?>" data-nombre="<?= htmlspecialchars($p['Nombre']) ?>" data-precio="<?= $p['Precio'] ?>">
                            <div class="producto-imagen">
                                <img src="/Spudys/assets/img/productos/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.png' ?>" 
                                     alt="<?= htmlspecialchars($p['Nombre']) ?>"
                                     onerror="this.src='/Spudys/assets/img/productos/default.png'">
                            </div>
                            <div class="producto-nombre"><?= htmlspecialchars($p['Nombre']) ?></div>
                            <div class="producto-precio">$<?= number_format($p['Precio'], 2) ?></div>
                            <button class="btn-agregar">➕ Agregar</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Panel del carrito y pago -->
            <div class="panel-carrito">
                <h3>📝 Pedido actual</h3>
                
                <div class="input-group">
                    <label>👤 Cliente:</label>
                    <select id="cliente-select">
                        <option value="nuevo">➕ Cliente nuevo (mostrador)</option>
                        <?php foreach($clientes as $c): ?>
                            <option value="<?= $c['ID_cliente'] ?>"><?= htmlspecialchars($c['Nombre'] . ' ' . $c['Apellido']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="lista-carrito">
                    <div class="carrito-vacio">📭 No hay productos agregados</div>
                </div>
                <div class="total-caja">
                    TOTAL: $<span id="total-carrito">0.00</span>
                </div>
                
                <div class="input-group">
                    <label>💵 Método de pago:</label>
                    <select id="metodo-pago">
                        <option value="E">💵 Efectivo</option>
                        <option value="T">💳 Tarjeta</option>
                    </select>
                </div>
                
                <div class="input-group" id="efectivo-group">
                    <label>💰 Monto recibido:</label>
                    <input type="number" id="monto-recibido" step="0.01" placeholder="0.00">
                </div>
                
                <div id="vuelto-div" style="display: none;">
                    <label>💸 Vuelto:</label>
                    <div class="vuelto">$<span id="vuelto">0.00</span></div>
                </div>
                
                <button id="procesar-pago" class="btn-pagar">✅ Cobrar y enviar a cocina</button>
                <button id="btn-cerrar-caja" class="btn-cerrar-caja">🔒 Cerrar caja</button>
            </div>
        </div>
    </div>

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
            
            const resCliente = await fetch('/Spudys/api/registrar_cliente.php', {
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
            const res = await fetch('/Spudys/api/registrar_pedido.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    items: carrito, 
                    id_cliente: clienteId, 
                    id_cajero: <?= $_SESSION['usuario']['id'] ?>,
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
        
        const res = await fetch('/Spudys/api/cerrar_caja.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id_cajero=<?= $_SESSION['usuario']['id'] ?>&monto_inicial=0&monto_final=0`
        });
        const data = await res.json();
        if (data.exito) {
            alert(`🔒 CIERRE DE CAJA\n💰 Total ventas hoy: $${data.resumen?.total_ventas || 0}\n📊 Pedidos: ${data.resumen?.total_pedidos || 0}\n💵 Efectivo: $${data.resumen?.efectivo || 0}\n💳 Tarjeta: $${data.resumen?.tarjeta || 0}`);
        } else {
            alert('Error al cerrar caja: ' + (data.error || 'desconocido'));
        }
    });
    </script>
</body>
</html>