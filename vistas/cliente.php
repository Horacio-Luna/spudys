<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
verificarSesion('cliente');

$productos = obtenerProductos($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Spudy's - Cliente</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fff5f0 0%, #ffe8e0 100%);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            color: white;
            padding: 20px 30px;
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
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .logo-area h1 {
            font-size: 24px;
            font-weight: bold;
        }

        .user-info {
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 50px;
            backdrop-filter: blur(5px);
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.02);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Layout */
        .main-layout {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .productos-section {
            flex: 2;
            min-width: 280px;
        }

        .pedido-section {
            flex: 1;
            min-width: 320px;
            background: white;
            border-radius: 24px;
            padding: 25px;
            position: sticky;
            top: 20px;
            height: fit-content;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,107,53,0.2);
        }

        /* Cards de productos */
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
        }

        .producto-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            cursor: pointer;
            border: 1px solid #eee;
        }

        .producto-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(255,107,53,0.2);
            border-color: #ff6b35;
        }

        .producto-imagen {
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #f8f9fa;
            position: relative;
        }

        .producto-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .producto-card:hover .producto-imagen img {
            transform: scale(1.08);
        }

        .producto-info {
            padding: 18px;
            text-align: center;
        }

        .producto-nombre {
            font-weight: bold;
            font-size: 1.2em;
            color: #333;
            margin-bottom: 5px;
        }

        .producto-precio {
            color: #ff6b35;
            font-weight: bold;
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        /* Controles de cantidad */
        .cantidad-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            background: #f8f9fa;
            border-radius: 50px;
            padding: 5px 10px;
            width: fit-content;
            margin: 0 auto;
        }

        .cantidad-btn {
            background: #ff6b35;
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.3em;
            font-weight: bold;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cantidad-btn:hover {
            background: #e55a2b;
            transform: scale(1.08);
        }

        .cantidad-btn:active {
            transform: scale(0.95);
        }

        .cantidad-num {
            font-weight: bold;
            font-size: 1.2em;
            min-width: 35px;
            text-align: center;
            color: #333;
        }

        /* Carrito */
        .pedido-section h3 {
            font-size: 1.5em;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 10px;
            display: inline-block;
        }

        .carrito-vacio {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .carrito-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .carrito-item-info {
            flex: 2;
        }

        .carrito-item-nombre {
            font-weight: bold;
            color: #333;
        }

        .carrito-item-cantidad {
            font-size: 0.85em;
            color: #666;
        }

        .carrito-item-precio {
            font-weight: bold;
            color: #ff6b35;
        }

        .total-pagar {
            font-size: 1.8em;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: linear-gradient(135deg, #fff3e8, #ffe8e0);
            border-radius: 16px;
            color: #ff6b35;
        }

        /* Métodos de pago */
        .metodos-pago {
            display: flex;
            gap: 12px;
            margin: 20px 0;
        }

        .metodo-btn {
            flex: 1;
            padding: 14px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            font-weight: bold;
            font-size: 0.9em;
        }

        .metodo-btn:hover {
            border-color: #ff6b35;
            transform: translateY(-2px);
        }

        .metodo-btn.selected {
            border-color: #ff6b35;
            background: linear-gradient(135deg, #fff3e8, #ffe8e0);
            color: #ff6b35;
        }

        /* QR Area - Solo imagen fija */
        .qr-area {
            display: none;
            text-align: center;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 16px;
            animation: fadeIn 0.3s ease;
        }

        .qr-area img {
            width: 200px;
            height: 200px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .qr-area .qr-total {
            font-size: 1.3em;
            font-weight: bold;
            color: #ff6b35;
            margin: 10px 0;
        }

        .qr-area p {
            color: #666;
            font-size: 13px;
            margin-top: 8px;
        }

        /* Efectivo Area */
        .efectivo-area {
            display: none;
            margin: 15px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
        }

        .efectivo-area label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .efectivo-area input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1em;
            transition: 0.2s;
        }

        .efectivo-area input:focus {
            border-color: #ff6b35;
            outline: none;
        }

        .vuelto {
            margin-top: 12px;
            padding: 12px;
            background: #d4edda;
            border-radius: 10px;
            text-align: center;
            color: #155724;
            font-weight: bold;
        }

        .btn-pagar {
            width: 100%;
            padding: 16px;
            font-size: 1.1em;
            margin-top: 20px;
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-pagar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,53,0.4);
        }

        .btn-pagar:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 12px;
            margin-top: 15px;
            border-left: 4px solid #28a745;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .productos-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }
            
            .pedido-section {
                position: static;
                margin-top: 20px;
            }
            
            .producto-imagen {
                height: 140px;
            }
            
            .qr-area img {
                width: 160px;
                height: 160px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-area">
            <div class="logo"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1>Spudy's</h1>
        </div>
        <div class="user-info">
            👋 Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        </div>
        <a href="/Spudys/logout.php" class="logout-btn">🚪 Cerrar sesión</a>
    </div>

    <div class="container">
        <div class="main-layout">
            <!-- Panel de productos -->
            <div class="productos-section">
                <div class="productos-grid" id="productos-container">
                    <?php foreach ($productos as $p): ?>
                        <div class="producto-card" data-id="<?= $p['ID_platillo'] ?>" data-nombre="<?= htmlspecialchars($p['Nombre']) ?>" data-precio="<?= $p['Precio'] ?>">
                            <div class="producto-imagen">
                                <img src="/Spudys/assets/img/productos/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.png' ?>" 
                                     alt="<?= htmlspecialchars($p['Nombre']) ?>"
                                     onerror="this.src='/Spudys/assets/img/productos/default.png'">
                            </div>
                            <div class="producto-info">
                                <div class="producto-nombre"><?= htmlspecialchars($p['Nombre']) ?></div>
                                <div class="producto-precio">$<?= number_format($p['Precio'], 2) ?></div>
                                <div class="cantidad-control">
                                    <button class="cantidad-btn" data-action="menos">−</button>
                                    <span class="cantidad-num">0</span>
                                    <button class="cantidad-btn" data-action="mas">+</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Panel de pedido y pago -->
            <div class="pedido-section">
                <h3>🛒 Tu Pedido</h3>
                <div id="lista-carrito">
                    <div class="carrito-vacio">📭 No hay productos agregados</div>
                </div>
                <div class="total-pagar">
                    Total: $<span id="total-carrito">0.00</span>
                </div>
                
                <h4>💳 Método de pago</h4>
                <div class="metodos-pago">
                    <div class="metodo-btn" data-metodo="E">💵 Efectivo</div>
                    <div class="metodo-btn" data-metodo="Q">📱 QR - Yape/Plin</div>
                </div>
                
                <!-- Área de QR - Imagen fija -->
                <div id="qr-area" class="qr-area">
                    <img src="/Spudys/assets/img/qr_pago.png" alt="Código QR para pagar">
                    <div class="qr-total">Monto a pagar: $<span id="qr-monto">0.00</span></div>
                    <p>📱 Escanea el código QR con Yape, Plin o tu banco</p>
                    <p style="font-size:12px; color:#999;">✅ Después de pagar, presiona el botón de abajo</p>
                </div>
                
                <!-- Área de Efectivo -->
                <div id="efectivo-area" class="efectivo-area">
                    <label>💰 Monto con que pagas:</label>
                    <input type="number" id="monto-recibido" step="0.01" placeholder="Ingresa el monto">
                    <div id="vuelto-area" class="vuelto" style="display:none">
                        💸 Vuelto: $<span id="vuelto">0.00</span>
                    </div>
                </div>
                
                <button id="btn-pagar" class="btn-pagar">✅ Pagar y Enviar a Cocina</button>
                
                <div id="mensaje-pedido"></div>
            </div>
        </div>
    </div>

    <script>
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
            const res = await fetch('/Spudys/api/registrar_pedido.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    items: carrito, 
                    id_cliente: <?= $_SESSION['usuario']['id'] ?>,
                    metodo_pago: metodoSeleccionado,
                    total: total
                })
            });
            const data = await res.json();
            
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

    // Seleccionar efectivo por defecto
    document.querySelector('[data-metodo="E"]').classList.add('selected');
    document.getElementById('efectivo-area').style.display = 'block';
    </script>
</body>
</html>