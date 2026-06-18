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
    <link rel="stylesheet" href="../assets/css/estilos_cliente.css">
    <link rel="stylesheet" href="../assets/css/estilos_en_general.css">
    <link rel="stylesheet" href="../assets/css/pestañas.css">
    <title>Spudy's - Cliente</title>
</head>
<body>
    <div class="header">
        <div class="logo-area">
            <div class="logo" onclick="mostrarTab('panel-compra')" style="cursor:pointer;"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1 onclick="mostrarTab('panel-compra')" style="cursor:pointer;">Spudy's</h1>
        </div>
        <div class="user-info">
            👋 Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        </div>
        <a href="#" class="logout-btn" onclick="mostrarTab('panel-compra'); return false;">🛒 Tienda</a>
        <a href="#" class="logout-btn" onclick="mostrarTab('historial-pedidos'); return false;">📦 Historial de Pedidos</a>
        <a href="#" class="logout-btn" id="cerrar-sesion">🚪 Cerrar sesión</a>
    </div>

    <div class="container">
        
        <div id="panel-compra" class="tab-content active">
            <div class="main-layout">
                <div class="productos-section">
                    <div class="productos-grid" id="productos-container">
                        <?php foreach ($productos as $p): ?>
                            <div class="producto-card" data-id="<?= $p['ID_platillo'] ?>" data-nombre="<?= htmlspecialchars($p['Nombre']) ?>" data-precio="<?= $p['Precio'] ?>">
                                <div class="producto-imagen">
                                    <img src="../assets/img/productos/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.png' ?>" 
                                         alt="<?= htmlspecialchars($p['Nombre']) ?>"
                                         onerror="this.src='../assets/img/productos/default.png'">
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
                    
                    <div id="qr-area" class="qr-area">
                        <img src="../assets/img/qr_pago.png" alt="Código QR para pagar">
                        <div class="qr-total">Monto a pagar: $<span id="qr-monto">0.00</span></div>
                        <p>📱 Escanea el código QR con Yape, Plin o tu banco</p>
                        <p style="font-size:12px; color:#999;">✅ Después de pagar, presiona el botón de abajo</p>
                    </div>
                    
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

        <div id="historial-pedidos" class="tab-content">
            <h3>📦 Historial de Pedidos</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>N° Pedido</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Factura</th>
                    </tr>
                </thead>
                <tbody id="tabla-pedidos">
                    </tbody>
            </table>
        </div>

    </div> <script>
    const CONFIG_USUARIO = {
        id: <?= json_encode($_SESSION['usuario']['id']) ?>,
        apiUrl: '../api/registrar_pedido.php'
    };
    </script>
    <script src="../assets/js/cliente.js"></script>
    <script src="../assets/js/cerrar_sesion.js"></script>
</body>
</html>