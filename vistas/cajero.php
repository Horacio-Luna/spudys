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
    <link rel="stylesheet" href="../assets/css/estilos_cajero_y_cocinero.css">
    <link rel="stylesheet" href="../assets/css/estilos_cajero.css">
    <link rel="stylesheet" href="../assets/css/estilos_en_general.css">
    <link rel="stylesheet" href="../assets/css/pestañas.css">
    <title>Spudy's - Cajero</title>
    <style>
        /* Reglas básicas por si tus CSS no las incluyen */
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-area">
            <div class="logo" onclick="mostrarTab('vistas-cajero')" style="cursor:pointer;"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1 onclick="mostrarTab('vistas-cajero')" style="cursor:pointer;">Spudy's - Cajero</h1>
        </div>
        <div class="user-info">
            👋 <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>  
        </div>
        <a href="#" class="logout-btn" onclick="mostrarTab('vistas-cajero'); return false;">🛒 Punto de Venta</a>
        <a href="#" class="logout-btn" onclick="mostrarTab('reportes'); return false;">📊 Historial de Cierres</a>
        <a href="#" class="logout-btn" id="cerrar-sesion">Salir</a>
    </div>

    <div class="container">
        
        <div id="vistas-cajero" class="tab-content active">
            <div class="layout-cajero">
                <div class="panel-productos card">
                    <h3>🍔 Menú de Productos</h3>
                    <div class="productos-grid" id="productos-container">
                        <?php foreach ($productos as $p): ?>
                            <div class="producto-card" data-id="<?= $p['ID_platillo'] ?>" data-nombre="<?= htmlspecialchars($p['Nombre']) ?>" data-precio="<?= $p['Precio'] ?>">
                                <div class="producto-imagen">
                                    <img src="../assets/img/productos/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.png' ?>" 
                                         alt="<?= htmlspecialchars($p['Nombre']) ?>"
                                         onerror="this.src='../assets/img/productos/default.png'">
                                </div>
                                <div class="producto-nombre"><?= htmlspecialchars($p['Nombre']) ?></div>
                                <div class="producto-precio">$<?= number_format($p['Precio'], 2) ?></div>
                                <button class="btn-agregar">➕ Agregar</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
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

        <div id="reportes" class="tab-content">

            <div class="card">
                <h3>📋 Historial de Cierres</h3>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Total Ventas</th>
                            <th>Pedidos</th>
                            <th>Acción</th>
                        </tr>
                    </thead>

                    <tbody id="lista-cierres">

                    </tbody>

                </table>
            </div>

        </div>

    </div> 
<script>
    const CONFIG_USUARIO = {
        id: <?= json_encode($_SESSION['usuario']['id']) ?>,
        apiUrl: '../api/cerrar_caja.php'
    };
    </script>
    <script src="../assets/js/cajero.js"></script>
    <script src="../assets/js/reloj.js"></script>
    <script src="../assets/js/cerrar_sesion.js"></script>
</body>
</html>