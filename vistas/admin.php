<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
verificarSesion('admin');

$stockBajo = verificarStockBajo($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spudy's - Administrador</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/estilos_administrador.css">
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
    <center><div class="logo"><img src="../assets/img/icon.png" alt="logo"></div></center>
        <h3>Administrador</h3>
        <a href="#" onclick="mostrarTab('reportes'); return false;">📊 Reportes</a>
        <a href="#" onclick="mostrarTab('reportes_anuales'); return false;">📅 Reportes Anuales</a>
        <a href="#" onclick="mostrarTab('inventario'); return false;">📦 Inventario</a>
        <a href="#" onclick="mostrarTab('menu'); return false;">🍔 Menú</a>
        <a href="#" onclick="mostrarTab('personal'); return false;">👥 Personal</a>
        <a href="#" id="cerrar-sesion">🚪 Salir</a>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h2>👋 Administrador: <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></h2>
            <p>📅 <span id="reloj"></span></p>
        </div>
        
        <div id="alertas-stock" class="alert-stock" style="<?= count($stockBajo) > 0 ? '' : 'display:none' ?>">
            <strong>⚠️ ALERTA DE STOCK BAJO:</strong><br>
            <?php foreach($stockBajo as $item): ?>
                • <?= htmlspecialchars($item['Nombre']) ?>: <?= $item['Stock'] ?> unidades<br>
            <?php endforeach; ?>
        </div>
        
        <!-- REPORTES -->
        <div id="reportes" class="tab-content active">
            <div class="card">
                <h3>📈 Reporte de Ventas</h3>
                <div class="tabs">
                    <button class="tab-btn reporte-btn" onclick="cargarReporte('diario', this)">📅 Diario</button>
                    <button class="tab-btn reporte-btn" onclick="cargarReporte('semanal', this)">📆 Semanal</button>
                    <button class="tab-btn reporte-btn" onclick="cargarReporte('mensual', this)">📅 Mensual</button>
                </div>
                <div id="resultado-reporte" class="flex-reportes"><div class="loading">Selecciona un período</div></div>
            </div>
            <div class="card">
                <h3>🏆 Productos Más Vendidos</h3>
                <div id="top-productos" class="loading">Cargando...</div>
            </div>
            <div class="card">
                <h3>⏰ Pedidos por Hora (Hoy)</h3>
                <div id="pedidos-hora" class="loading">Cargando...</div>
            </div>
        </div>
        <!-- PESTAÑA REPORTES ANUALES -->
<div id="reportes_anuales" class="tab-content">
    <div class="card">
        <h3>📅 Reporte de Ventas Anuales</h3>
        <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
            <label style="font-weight: bold;">📆 Seleccionar Año:</label>
            <select id="selector-anio" style="padding: 8px 15px; border-radius: 8px; border: 1px solid #ddd;">
                <option value="2024">2024</option>
                <option value="2025">2025</option>
                <option value="2026" selected>2026</option>
                <option value="2027">2027</option>
                <option value="2028">2028</option>
            </select>
            <button id="btn-cargar-anual" class="btn-primary">🔍 Consultar</button>
        </div>
        <div id="resultado-anual" class="flex-reportes"><div class="loading">Selecciona un año y presiona Consultar</div></div>
    </div>
    
    <div class="card">
        <h3>📈 Indicadores Financieros Clave</h3>
        <div id="indicadores-clave" class="flex-reportes"><div class="loading">Cargando...</div></div>
    </div>
    
    <div class="card">
        <h3>📋 Ventas Mensuales</h3>
        <div id="tabla-mensual" class="loading">Cargando...</div>
    </div>
    
    <div class="card">
        <h3>🏆 Top 10 Productos Más Vendidos</h3>
        <div id="top-anual" class="loading">Cargando...</div>
    </div>
    
    <div class="card">
        <h3>⭐ Clientes Frecuentes (Top 10)</h3>
        <div id="top-clientes" class="loading">Cargando...</div>
    </div>
    
    <div class="card">
        <h3>📅 Comparativa vs Año Anterior</h3>
        <div id="comparativa-mensual" class="loading">Cargando...</div>
    </div>
</div>
        <!-- PESTAÑA INVENTARIO -->
<div id="inventario" class="tab-content">
    <div class="card">
        <h3>📦 Control de Inventario</h3>
        
        <!-- Formulario para agregar nuevo ingrediente -->
        <div class="form-agregar">
            <div class="campo">
                <label>🍽️ Nuevo Ingrediente</label>
                <input type="text" id="nuevo-ingrediente-nombre" placeholder="Ej: Carne molida" autocomplete="off">
            </div>
            <div class="campo">
                <label>📊 Stock inicial</label>
                <input type="number" id="nuevo-ingrediente-stock" placeholder="Cantidad" value="0">
            </div>
            <button id="btn-agregar-ingrediente" class="btn-agregar">➕ Agregar</button>
        </div>
        
        <div class="table-responsive">
            <table class="data-table" id="tabla-inventario">
                <thead>
                    <tr>
                        <th>Ingrediente</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="loading">Cargando......</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
        
        <!-- PESTAÑA MENÚ -->
<div id="menu" class="tab-content">
    <div class="card">
        <h3>🍔 Gestión de Menú</h3>
        <div class="form-agregar">
            <div class="campo"><label>🍔 Producto</label><input type="text" id="prod-nombre" placeholder="Nombre"></div>
            <div class="campo"><label>💰 Precio</label><input type="number" id="prod-precio" step="0.01" placeholder="0.00"></div>
            <div class="campo"><label>📝 Descripción</label><textarea id="prod-descripcion" rows="1" placeholder="Descripción"></textarea></div>
            <div class="campo">
                <label>🖼️ Imagen del producto</label>
                <p style="font-size:small;">(370x180) recomendado</p>
                <input type="file" id="prod-imagen" accept="image/jpeg,image/png,image/jpg">
                <div id="vista-previa" style="margin-top:10px; display:none;">
                    <img id="previa-img" src="" style="width:80px; height:80px; object-fit:cover; border-radius:10px;">
                    <span id="nombre-imagen" style="font-size:11px; display:block;"></span>
        </div>
</div>
            <button id="btn-agregar-producto" class="btn-agregar">➕ Agregar</button>
        </div>
        
        <div id="editar-ingredientes-panel" style="display:none; margin-top:20px; padding:15px; background:#f8f9fa; border-radius:12px;">
            <h4>🔧 Editar ingredientes de: <span id="producto-seleccionado-nombre"></span></h4>
            <div id="lista-ingredientes-editar"></div>
            <button id="btn-agregar-ingrediente-producto" class="btn-editar">➕ Agregar ingrediente</button>
            <button id="btn-guardar-ingredientes" class="btn-guardar">💾 Guardar</button>
            <button id="btn-cancelar-edicion" class="btn-eliminar">❌ Cancelar</button>
        </div>
        
        <div class="table-responsive">
            <table class="data-table" id="tabla-menu">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Descripción</th>
                        <th>Ingredientes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="loading">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
        
        <!-- PESTAÑA PERSONAL -->
<div id="personal" class="tab-content">
    <div class="card">
        <h3>👥 Gestión de Personal</h3>
        
        <!-- Formulario para agregar nuevo empleado -->
        <div class="form-agregar" style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 25px;">
            <h4 style="width:100%; margin-bottom:15px;">➕ Agregar Nuevo Empleado</h4>
            <div class="campo">
                <label>👤 Nombre</label>
                <input type="text" id="emp-nombre" placeholder="Nombre" autocomplete="off">
            </div>
            <div class="campo">
                <label>📝 Apellido</label>
                <input type="text" id="emp-apellido" placeholder="Apellido" autocomplete="off">
            </div>
            <div class="campo">
                <label>🎭 Rol</label>
                <select id="emp-rol">
                    <option value="cajero">💰 Cajero</option>
                    <option value="cocinero">🍳 Cocinero</option>
                    <option value="admin">👑 Administrador</option>
                </select>
            </div>
            <div class="campo">
                <label>📧 Correo</label>
                <input type="email" id="emp-correo" placeholder="correo@ejemplo.com" autocomplete="off">
            </div>
            <div class="campo">
                <label>📱 Teléfono</label>
                <input type="text" id="emp-telefono" placeholder="Teléfono" autocomplete="off">
            </div>
            <div class="campo">
                <label>💰 Sueldo (Bs)</label>
                <input type="number" id="emp-sueldo" placeholder="Sueldo" step="0.01" value="0">
            </div>
            <div class="campo">
                <label>⏰ Horario entrada</label>
                <input type="time" id="emp-entrada" value="09:00">
            </div>
            <div class="campo">
                <label>⏰ Horario salida</label>
                <input type="time" id="emp-salida" value="21:00">
            </div>
            <div class="campo">
                <label>🔑 Contraseña</label>
                <input type="text" id="emp-pass" placeholder="Contraseña" value="123456">
            </div>
            <button id="btn-agregar-empleado" class="btn-agregar">➕ Agregar Empleado</button>
        </div>
        
        <div class="table-responsive">
            <table class="data-table" id="tabla-personal">
                <thead>
                    <tr style="background:#ff6b35; color:white;">
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Sueldo (Bs)</th>
                        <th>Horario</th>
                        <th>Fecha Contrato</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="8" class="loading">Cargando personal...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    const CONFIG_USUARIO = {
        id: <?= json_encode($_SESSION['usuario']['id']) ?>,
        apiUrl: '../api/registrar_pedido.php'
    };
</script>
<script src="../assets/js/administrador.js"></script>
<script src="../assets/js/reloj.js"></script>
<script src="../assets/js/cerrar_sesion.js"></script>
</body>
</html>