<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
verificarSesion('admin');

$stockBajo = verificarStockBajo($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spudy's - Administrador</title>
    <link rel="stylesheet" href="/spudys/assets/css/style.css">
    <style>
 * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f0f2f5 0%, #e9ecef 100%);
    min-height: 100vh;
}

.dashboard-container {
    display: flex;
    min-height: 100vh;
}

/* ============ SIDEBAR ============ */
.sidebar {
    width: 280px;
    background: linear-gradient(180deg, #1a252f 0%, #2c3e50 100%);
    color: white;
    padding: 25px 20px;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1);
}

.sidebar h3 {
    text-align: center;
    margin-bottom: 35px;
    font-size: 1.4em;
    font-weight: 600;
    letter-spacing: 1px;
    border-bottom: 2px solid #ff6b35;
    display: inline-block;
    width: 100%;
    padding-bottom: 12px;
}

.sidebar a {
    display: block;
    padding: 12px 18px;
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    margin: 8px 0;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 15px;
}

.sidebar a:hover {
    background: #ff6b35;
    color: white;
    transform: translateX(5px);
}

/* ============ MAIN CONTENT ============ */
.main-content {
    flex: 1;
    padding: 25px;
    overflow-x: auto;
}

.top-bar {
    background: white;
    padding: 18px 25px;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    border: 1px solid rgba(255,107,53,0.1);
}

.top-bar h2 {
    color: #2c3e50;
    font-size: 1.3em;
}

.top-bar p {
    color: #6c757d;
    font-weight: 500;
}

/* ============ CARDS ============ */
.card {
    background: white;
    border-radius: 24px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid rgba(0,0,0,0.03);
}

.card:hover {
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.card h3 {
    color: #2c3e50;
    font-size: 1.2em;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ff6b35;
    display: inline-block;
}

/* ============ TABS ============ */
.tabs {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.tab-btn {
    background: #f8f9fa;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    font-size: 14px;
    color: #495057;
}

.tab-btn:hover {
    background: #ff6b35;
    color: white;
    transform: translateY(-2px);
}

.tab-btn.active {
    background: #ff6b35;
    color: white;
    box-shadow: 0 4px 12px rgba(255,107,53,0.3);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ============ TABLAS ============ */
.table-responsive {
    overflow-x: auto;
    border-radius: 16px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.data-table th,
.data-table td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.data-table th {
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
    font-weight: 600;
    position: sticky;
    top: 0;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.data-table tr:hover {
    background: #f8f9fa;
}

/* ============ BOTONES ============ */
.btn-editar, .btn-eliminar, .btn-agregar, .btn-danger, .btn-primary, .btn-guardar {
    padding: 6px 14px;
    margin: 2px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
    font-weight: 500;
}

.btn-editar {
    background: #ffc107;
    color: #000;
}

.btn-editar:hover {
    background: #e0a800;
    transform: scale(1.02);
}

.btn-eliminar, .btn-danger {
    background: #dc3545;
    color: white;
}

.btn-eliminar:hover, .btn-danger:hover {
    background: #c82333;
    transform: scale(1.02);
}

.btn-guardar {
    background: #28a745;
    color: white;
}

.btn-guardar:hover {
    background: #218838;
    transform: scale(1.02);
}

.btn-agregar {
    background: linear-gradient(135deg, #17a2b8, #138496);
    color: white;
}

.btn-agregar:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 10px rgba(23,162,184,0.3);
}

.btn-primary {
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
}

.btn-primary:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 12px rgba(255,107,53,0.3);
}

/* ============ FORMULARIOS ============ */
.form-agregar {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 20px;
    margin-bottom: 25px;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: flex-end;
    border: 1px solid #e9ecef;
}

.form-agregar .campo {
    flex: 1;
    min-width: 160px;
}

.form-agregar label {
    display: block;
    font-size: 0.8em;
    font-weight: 600;
    margin-bottom: 6px;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-agregar input, 
.form-agregar textarea, 
.form-agregar select {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-agregar input:focus, 
.form-agregar textarea:focus, 
.form-agregar select:focus {
    border-color: #ff6b35;
    outline: none;
    box-shadow: 0 0 0 3px rgba(255,107,53,0.1);
}

/* ============ INGREDIENTES BADGES ============ */
.ingredientes-container {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    max-width: 300px;
}

.badge-ingrediente {
    display: inline-block;
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    color: #495057;
    white-space: nowrap;
    transition: 0.2s;
}

/* ============ STOCK INPUTS ============ */
.stock-input {
    width: 80px;
    padding: 8px;
    text-align: center;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-weight: 500;
}

.stock-input:focus {
    border-color: #ff6b35;
    outline: none;
}

/* ============ FILA DE INGREDIENTES (edición) ============ */
.fila-ingrediente {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
    align-items: center;
    flex-wrap: wrap;
    background: white;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.fila-ingrediente select {
    flex: 2;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.fila-ingrediente input {
    flex: 1;
    min-width: 80px;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.btn-eliminar-fila {
    background: #dc3545;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.btn-eliminar-fila:hover {
    background: #c82333;
    transform: scale(1.02);
}

/* ============ ALERTAS ============ */
.alert-stock {
    background: #fff3cd;
    border-left: 5px solid #ffc107;
    padding: 14px 18px;
    margin-bottom: 20px;
    border-radius: 16px;
    font-size: 14px;
}

/* ============ REPORTES ============ */
.reporte-card {
    background: linear-gradient(135deg, #f8f9fa, white);
    border-radius: 20px;
    padding: 25px 20px;
    text-align: center;
    transition: all 0.2s;
    border: 1px solid rgba(255,107,53,0.1);
}

.reporte-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.flex-reportes {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.flex-reportes .reporte-card {
    flex: 1;
    min-width: 160px;
}

.reporte-numero {
    font-size: 2.2em;
    font-weight: 800;
    color: #ff6b35;
    margin-bottom: 8px;
}

.reporte-label {
    color: #6c757d;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.loading {
    text-align: center;
    padding: 40px;
    color: #adb5bd;
    font-style: italic;
}

/* ============ TABLA DE REPORTES ============ */
.tabla-reporte {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 16px;
    overflow: hidden;
}

.tabla-reporte th {
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
    padding: 12px;
    font-weight: 600;
}

.tabla-reporte td {
    padding: 10px 12px;
    border-bottom: 1px solid #e9ecef;
}

.tabla-reporte tr:hover {
    background: #f8f9fa;
}

/* ============ ACCIONES ============ */
.acciones-container {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}

.acciones-cell {
    white-space: normal !important;
    min-width: 130px;
}

/* ============ RESPONSIVE ============ */
@media (max-width: 768px) {
    .dashboard-container {
        flex-direction: column;
    }
    
    .sidebar {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 15px;
    }
    
    .sidebar a {
        display: inline-block;
        padding: 8px 16px;
        font-size: 13px;
        margin: 2px;
    }
    
    .sidebar h3 {
        width: 100%;
        text-align: center;
        margin-bottom: 15px;
    }
    
    .form-agregar {
        flex-direction: column;
    }
    
    .form-agregar .campo {
        width: 100%;
    }
    
    .data-table {
        font-size: 12px;
    }
    
    .data-table th, 
    .data-table td {
        padding: 8px 6px;
    }
    
    .ingredientes-container {
        max-width: 120px;
    }
    
    .badge-ingrediente {
        font-size: 9px;
        padding: 3px 8px;
    }
    
    .flex-reportes {
        flex-direction: column;
    }
}

/* ============ MODO OSCURO PARA TABLAS ============ */
.data-table {
    border-radius: 16px;
    overflow: hidden;
}

/* ============ SELECTORES ============ */
select, input[type="text"], input[type="number"], input[type="email"], input[type="time"], textarea {
    font-family: inherit;
}

/* ============ LOGO ============ */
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
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
    </style>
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
        <a href="/spudys/logout.php">🚪 Salir</a>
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
// ============ RELOJ EN TIEMPO REAL ============
function actualizarReloj() {
    const ahora = new Date();
    const dia = String(ahora.getDate()).padStart(2, '0');
    const mes = String(ahora.getMonth() + 1).padStart(2, '0');
    const anio = ahora.getFullYear();
    const horas = String(ahora.getHours()).padStart(2, '0');
    const minutos = String(ahora.getMinutes()).padStart(2, '0');
    const segundos = String(ahora.getSeconds()).padStart(2, '0');
    const relojElement = document.getElementById('reloj');
    if (relojElement) relojElement.textContent = `${dia}/${mes}/${anio} ${horas}:${minutos}:${segundos}`;
}
actualizarReloj();
setInterval(actualizarReloj, 1000);

// ============ VARIABLES GLOBALES ============
let editandoIngredienteId = null, editandoProductoId = null, editandoEmpleadoId = null, editandoEmpleadoRol = null, productoEnEdicion = null;
let listaIngredientesGlobal = [], agregandoFlag = false;

// ============ UTILIDADES ============
function escapeHtml(t) { if (!t) return ''; const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

function mostrarTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    const tab = document.getElementById(tabId);
    if (tab) tab.classList.add('active');
    if (tabId === 'inventario') cargarInventario();
    if (tabId === 'menu') { cargarMenu(); cargarIngredientesSelect(); }
    if (tabId === 'personal') cargarPersonal();
    if (tabId === 'reportes') { cargarTopProductos(); cargarPedidosHora(); }
    if (tabId === 'reportes_anuales') {
        const anioActual = new Date().getFullYear();
        const selector = document.getElementById('selector-anio');
        if (selector) selector.value = anioActual;
        cargarReporteAnual();
    }
}

async function api(url, data = null) {
    const opts = { headers: { 'Content-Type': 'application/json' } };
    if (data) { opts.method = 'POST'; opts.body = JSON.stringify(data); }
    const res = await fetch(url, opts);
    return res.json();
}

// ============ REPORTES ============
async function cargarReporte(p, btn) {
    document.querySelectorAll('#reportes .tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    const data = await api(`/spudys/api/reporte_ventas.php?tipo=${p}`);
    const container = document.getElementById('resultado-reporte');
    if (!container) return;
    container.innerHTML = data.exito ? `
        <div class="reporte-card"><div class="reporte-numero">$${parseFloat(data.total_ventas).toFixed(2)}</div><div>💰 Total Ventas</div></div>
        <div class="reporte-card"><div class="reporte-numero">${data.transacciones}</div><div>📊 Transacciones</div></div>
        <div class="reporte-card"><div class="reporte-numero">${p === 'diario' ? 'Hoy' : (p === 'semanal' ? 'Semana' : 'Mes')}</div><div>📅 Período</div></div>
    ` : `<div class="loading">❌ Error</div>`;
}

async function cargarTopProductos() {
    const data = await api('/spudys/api/reporte_productos_mas_vendidos.php');
    const cont = document.getElementById('top-productos');
    if (!cont) return;
    if (!data.length) { cont.innerHTML = '<div class="loading">📭 Sin ventas</div>'; return; }
    cont.innerHTML = `<table class="tabla-reporte"><thead><tr style="background:#ff6b35;color:white"><th>Producto</th><th>Cantidad</th><th>Ingresos</th></tr></thead><tbody>${data.map(p => `<tr><td><strong>${escapeHtml(p.producto)}</strong></td><td style="text-align:center">${p.total_vendido}</td><td style="color:#28a745; font-weight:bold">$${p.ingresos}</td></tr>`).join('')}</tbody></table>`;
}

async function cargarPedidosHora() {
    const data = await api('/spudys/api/reporte_pedidos_por_hora.php');
    const cont = document.getElementById('pedidos-hora');
    if (!cont) return;
    if (!data.length) { cont.innerHTML = '<div class="loading">📭 Sin pedidos</div>'; return; }
    const maxPedidos = Math.max(...data.map(h => h.cantidad_pedidos), 1);
    cont.innerHTML = `<table class="tabla-reporte"><thead><tr style="background:#ff6b35;color:white"><th>Hora</th><th>Pedidos</th></tr></thead><tbody>${
        data.map(h => {
            const barWidth = (h.cantidad_pedidos / maxPedidos) * 100;
            return `<tr>
                <td style="width:80px"><strong>${h.hora}:00 - ${h.hora+1}:00</strong></td>
                <td><div style="display:flex; align-items:center; gap:10px;">
                    <span style="min-width:40px; font-weight:bold;">${h.cantidad_pedidos}</span>
                    <div style="flex:1; background:#e9ecef; border-radius:10px; height:25px; overflow:hidden;">
                        <div style="background:linear-gradient(90deg, #ff6b35, #f7931e); width:${barWidth}%; height:100%; border-radius:10px; display:flex; align-items:center; justify-content:flex-end; padding-right:8px; color:white; font-size:11px; font-weight:bold;">
                            ${barWidth > 15 ? h.cantidad_pedidos : ''}
                        </div>
                    </div>
                </div></td>
            </tr>`;
        }).join('')
    }</tbody></table>`;
}

// ============ INVENTARIO ============
async function cargarInventario() {
    const data = await api('/spudys/api/gestion_inventario.php?accion=listar');
    const tbody = document.querySelector('#tabla-inventario tbody');
    if (!tbody) return;
    if (!data.length) { tbody.innerHTML = '<tr><td colspan="5" class="loading">📭 Sin ingredientes</td></tr>'; return; }
    tbody.innerHTML = data.map(i => `
        <tr>
            <td><strong>${escapeHtml(i.Nombre)}</strong></td>
            <td><input type="number" id="stock-${i.ID_ingrediente}" value="${i.Stock}" class="stock-input"> <span style="font-size:11px">unidades</span></td>
            <td>10</td>
            <td>${i.Stock < 10 ? '🔴 Bajo' : '🟢 Normal'}</td>
            <td class="acciones-cell"><div class="acciones-container">
                <button onclick="editarIngrediente(${i.ID_ingrediente}, '${escapeHtml(i.Nombre)}', ${i.Stock})" class="btn-editar">✏️ Editar</button>
                <button onclick="eliminarIngrediente(${i.ID_ingrediente}, '${escapeHtml(i.Nombre)}')" class="btn-eliminar">🗑️ Eliminar</button>
            </div></td>
        </tr>
    `).join('');
}

function editarIngrediente(id, nombre, stock) {
    editandoIngredienteId = id;
    document.getElementById('nuevo-ingrediente-nombre').value = nombre;
    document.getElementById('nuevo-ingrediente-stock').value = stock;
    const btn = document.getElementById('btn-agregar-ingrediente');
    btn.innerHTML = '✏️ Actualizar Ingrediente';
    btn.style.background = '#ffc107';
    btn.onclick = async () => {
        const res = await api('/spudys/api/gestion_inventario.php?accion=actualizar_nombre', { id_ingrediente: id, nombre: document.getElementById('nuevo-ingrediente-nombre').value, stock: document.getElementById('nuevo-ingrediente-stock').value });
        if (res.exito) { alert('✅ Actualizado'); resetInventario(); cargarInventario(); cargarIngredientesSelect(); }
        else alert('❌ ' + res.error);
    };
}

function resetInventario() {
    document.getElementById('nuevo-ingrediente-nombre').value = '';
    document.getElementById('nuevo-ingrediente-stock').value = '0';
    const btn = document.getElementById('btn-agregar-ingrediente');
    btn.innerHTML = '➕ Agregar';
    btn.style.background = '#17a2b8';
    btn.onclick = agregarIngrediente;
    editandoIngredienteId = null;
}

async function agregarIngrediente() {
    const nombre = document.getElementById('nuevo-ingrediente-nombre').value.trim();
    const stock = document.getElementById('nuevo-ingrediente-stock').value;
    if (!nombre) return alert('❌ Nombre requerido');
    const res = await api('/spudys/api/gestion_inventario.php?accion=agregar', { nombre, stock });
    if (res.exito) { resetInventario(); cargarInventario(); cargarIngredientesSelect(); }
}

async function eliminarIngrediente(id, nombre) {
    if (!confirm(`¿Eliminar ${nombre}?`)) return;
    const res = await api('/spudys/api/gestion_inventario.php?accion=eliminar', { id_ingrediente: id });
    if (res.exito) { alert('✅ Eliminado'); cargarInventario(); cargarMenu(); }
}

// ============ MENÚ ============
async function cargarIngredientesSelect() {
    listaIngredientesGlobal = await api('/spudys/api/gestion_inventario.php?accion=listar') || [];
}

async function cargarMenu() {
    if (agregandoFlag) return;
    agregandoFlag = true;
    const productos = await api('/spudys/api/gestion_menu.php?accion=listar');
    const tbody = document.querySelector('#tabla-menu tbody');
    if (!tbody) { agregandoFlag = false; return; }
    if (!productos.length) { tbody.innerHTML = '<tr><td colspan="5" class="loading">📭 Sin productos</td></tr>'; agregandoFlag = false; return; }
    tbody.innerHTML = productos.map(p => `
        <tr>
            <td><strong>${escapeHtml(p.Nombre)}</strong></td>
            <td>$${p.Precio}</td>
            <td>${escapeHtml(p.Descripcion || '')}</td>
            <td class="ingredientes-container">${(p.ingredientes || []).map(i => `<span class="badge-ingrediente">${i.ingrediente_nombre} x${i.cantidad_necesaria}</span>`).join('') || 'Sin ingredientes'}</td>
            <td class="acciones-cell"><div class="acciones-container">
                <button onclick="editarProducto(${p.ID_platillo}, '${escapeHtml(p.Nombre)}', ${p.Precio}, '${escapeHtml(p.Descripcion || '')}')" class="btn-editar">✏️ Editar</button>
                <button onclick="abrirEditarIngredientes(${p.ID_platillo}, '${escapeHtml(p.Nombre)}')" class="btn-editar" style="background:#17a2b8;">📦 Ingredientes</button>
                <button onclick="eliminarProducto(${p.ID_platillo})" class="btn-eliminar">🗑️ Eliminar</button>
            </div></td>
        </tr>
    `).join('');
    agregandoFlag = false;
}

async function agregarProducto() {
    const nombre = document.getElementById('prod-nombre').value.trim();
    const precio = parseFloat(document.getElementById('prod-precio').value);
    const descripcion = document.getElementById('prod-descripcion').value;
    const fileInput = document.getElementById('prod-imagen');
    if (!nombre || isNaN(precio)) return alert('❌ Nombre y precio requeridos');
    
    let nombreImagen = 'default.png';
    if (fileInput && fileInput.files.length > 0) {
        const formData = new FormData();
        formData.append('imagen', fileInput.files[0]);
        const resImg = await fetch('/Spudys/api/subir_imagen.php', { method: 'POST', body: formData });
        const dataImg = await resImg.json();
        if (dataImg.exito) nombreImagen = dataImg.nombre_archivo;
    }
    
    const res = await api('/Spudys/api/gestion_menu.php?accion=agregar', { nombre, precio, descripcion, id_administrador: 1, imagen: nombreImagen });
    if (res.exito) {
        alert('✅ Producto creado');
        document.getElementById('prod-nombre').value = '';
        document.getElementById('prod-precio').value = '';
        document.getElementById('prod-descripcion').value = '';
        if (fileInput) fileInput.value = '';
        const vistaPrevia = document.getElementById('vista-previa');
        if (vistaPrevia) vistaPrevia.style.display = 'none';
        cargarMenu();
    } else alert('❌ ' + res.error);
}

function editarProducto(id, nombre, precio, descripcion) {
    editandoProductoId = id;
    document.getElementById('prod-nombre').value = nombre;
    document.getElementById('prod-precio').value = precio;
    document.getElementById('prod-descripcion').value = descripcion;
    const btn = document.getElementById('btn-agregar-producto');
    btn.innerHTML = '✏️ Actualizar Producto';
    btn.style.background = '#ffc107';
    btn.onclick = async () => {
        const res = await api('/spudys/api/gestion_menu.php?accion=actualizar', { id_platillo: id, nombre: document.getElementById('prod-nombre').value, precio: parseFloat(document.getElementById('prod-precio').value), descripcion: document.getElementById('prod-descripcion').value });
        if (res.exito) { alert('✅ Actualizado'); resetProducto(); cargarMenu(); }
        else alert('❌ ' + res.error);
    };
}

function resetProducto() {
    document.getElementById('prod-nombre').value = '';
    document.getElementById('prod-precio').value = '';
    document.getElementById('prod-descripcion').value = '';
    const btn = document.getElementById('btn-agregar-producto');
    btn.innerHTML = '➕ Agregar';
    btn.style.background = '#17a2b8';
    btn.onclick = agregarProducto;
    editandoProductoId = null;
}

async function abrirEditarIngredientes(id, nombre) {
    productoEnEdicion = id;
    document.getElementById('producto-seleccionado-nombre').innerText = nombre;
    document.getElementById('editar-ingredientes-panel').style.display = 'block';
    const data = await api(`/spudys/api/gestion_menu.php?accion=obtener&id=${id}`);
    const cont = document.getElementById('lista-ingredientes-editar');
    cont.innerHTML = '';
    if (!data.length || !data[0].ID_ingrediente) { cont.innerHTML = '<p>Sin ingredientes</p>'; return; }
    data.forEach(ing => { if (ing.ID_ingrediente) agregarFilaIngrediente(ing.ID_ingrediente, ing.ingrediente_nombre, ing.cantidad_necesaria); });
}

function agregarFilaIngrediente(idIng, nombreIng, cant) {
    const div = document.createElement('div');
    div.className = 'fila-ingrediente';
    div.innerHTML = `<select class="ingrediente-select-edit" style="flex:2">${listaIngredientesGlobal.map(i => `<option value="${i.ID_ingrediente}" ${i.ID_ingrediente == idIng ? 'selected' : ''}>${i.Nombre} (Stock: ${i.Stock})</option>`).join('')}</select>
        <input type="number" class="ingrediente-cantidad-edit" value="${cant}" min="1" style="width:80px">
        <button class="btn-eliminar-fila-edit" style="background:#dc3545;color:white;border:none;padding:8px 12px;border-radius:6px;">🗑️</button>`;
    document.getElementById('lista-ingredientes-editar').appendChild(div);
    div.querySelector('.btn-eliminar-fila-edit').onclick = () => div.remove();
}

document.getElementById('btn-agregar-ingrediente-producto').onclick = () => {
    if (!listaIngredientesGlobal.length) return alert('❌ Primero crea ingredientes');
    agregarFilaIngrediente(listaIngredientesGlobal[0].ID_ingrediente, listaIngredientesGlobal[0].Nombre, 1);
};

document.getElementById('btn-guardar-ingredientes').onclick = async () => {
    if (!productoEnEdicion) return;
    const ingredientes = [];
    document.querySelectorAll('#lista-ingredientes-editar .fila-ingrediente').forEach(f => {
        const sel = f.querySelector('.ingrediente-select-edit'), cant = f.querySelector('.ingrediente-cantidad-edit').value;
        if (sel && sel.value) ingredientes.push({ id_ingrediente: sel.value, cantidad: parseInt(cant) });
    });
    if (!ingredientes.length) return alert('❌ Al menos un ingrediente');
    const res = await api('/spudys/api/gestion_menu.php?accion=actualizar_ingredientes', { id_platillo: productoEnEdicion, ingredientes });
    if (res.exito) { alert('✅ Ingredientes guardados'); document.getElementById('editar-ingredientes-panel').style.display = 'none'; productoEnEdicion = null; cargarMenu(); }
};

document.getElementById('btn-cancelar-edicion').onclick = () => {
    document.getElementById('editar-ingredientes-panel').style.display = 'none';
    productoEnEdicion = null;
};

async function eliminarProducto(id) {
    if (!confirm('¿Eliminar producto?')) return;
    const res = await api('/spudys/api/gestion_menu.php?accion=eliminar', { id_platillo: id });
    if (res.exito) { alert('✅ Eliminado'); cargarMenu(); }
}

// Vista previa de imagen
const prodImagen = document.getElementById('prod-imagen');
if (prodImagen) {
    prodImagen.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const previaImg = document.getElementById('previa-img');
                const nombreImagen = document.getElementById('nombre-imagen');
                const vistaPrevia = document.getElementById('vista-previa');
                if (previaImg) previaImg.src = event.target.result;
                if (nombreImagen) nombreImagen.innerText = file.name;
                if (vistaPrevia) vistaPrevia.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
}

// ============ PERSONAL ============
async function cargarPersonal() {
    const data = await api('/spudys/api/gestion_personal.php?accion=listar');
    const tbody = document.querySelector('#tabla-personal tbody');
    if (!tbody) return;
    if (!data.length) { tbody.innerHTML = '<tr><td colspan="8" class="loading">📭 Sin personal</td></tr>'; return; }
    tbody.innerHTML = data.map(e => `
        <tr>
            <td><strong>${escapeHtml(e.nombre_completo)}</strong></td>
            <td>${e.rol === 'admin' ? '👑 Admin' : (e.rol === 'cajero' ? '💰 Cajero' : '🍳 Cocinero')}</td>
            <td>${escapeHtml(e.Correo || '-')}</td>
            <td>${escapeHtml(e.Telefono || '-')}</td>
            <td><input type="number" id="sueldo-${e.id}-${e.rol}" value="${e.sueldo || 0}" class="stock-input"></td>
            <td><input type="time" id="entrada-${e.id}-${e.rol}" value="${e.horario_entrada || '09:00'}"> - <input type="time" id="salida-${e.id}-${e.rol}" value="${e.horario_salida || '21:00'}"></td>
            <td>${e.fecha_contrato || '-'}</td>
            <td class="acciones-cell"><div class="acciones-container">
                <button onclick="editarEmpleado('${e.rol}', ${e.id}, '${escapeHtml(e.nombre_completo)}', '${escapeHtml(e.Correo || '')}', '${escapeHtml(e.Telefono || '')}', ${e.sueldo || 0}, '${e.horario_entrada || '09:00'}', '${e.horario_salida || '21:00'}')" class="btn-editar">✏️ Editar</button>
                <button onclick="actualizarPersonal('${e.rol}', ${e.id})" class="btn-guardar">💾 Guardar</button>
                <button onclick="despedirPersonal('${e.rol}', ${e.id}, '${escapeHtml(e.nombre_completo)}')" class="btn-eliminar">🗑️ Despedir</button>
            </div></td>
        </tr>
    `).join('');
}

async function actualizarPersonal(rol, id) {
    const res = await api('/spudys/api/gestion_personal.php?accion=actualizar', { rol, id, sueldo: document.getElementById(`sueldo-${id}-${rol}`).value, horario_entrada: document.getElementById(`entrada-${id}-${rol}`).value, horario_salida: document.getElementById(`salida-${id}-${rol}`).value });
    alert(res.exito ? '✅ Actualizado' : '❌ ' + res.error);
}

function editarEmpleado(rol, id, nombreCompleto, correo, telefono, sueldo, entrada, salida) {
    editandoEmpleadoId = id;
    editandoEmpleadoRol = rol;
    const partes = nombreCompleto.split(' ');
    document.getElementById('emp-nombre').value = partes[0] || '';
    document.getElementById('emp-apellido').value = partes.slice(1).join(' ') || '';
    document.getElementById('emp-rol').value = rol;
    document.getElementById('emp-correo').value = correo;
    document.getElementById('emp-telefono').value = telefono;
    document.getElementById('emp-sueldo').value = sueldo;
    document.getElementById('emp-entrada').value = entrada;
    document.getElementById('emp-salida').value = salida;
    document.getElementById('emp-pass').value = '';
    document.getElementById('emp-pass').placeholder = 'Dejar vacío para no cambiar';
    
    const btn = document.getElementById('btn-agregar-empleado');
    btn.innerHTML = '✏️ Actualizar Empleado';
    btn.style.background = '#ffc107';
    btn.onclick = async () => {
        const nuevaPass = document.getElementById('emp-pass').value;
        const res = await api('/spudys/api/gestion_personal.php?accion=actualizar_completo', { 
            id: editandoEmpleadoId, rol: editandoEmpleadoRol, 
            nombre: document.getElementById('emp-nombre').value, apellido: document.getElementById('emp-apellido').value, 
            nuevo_rol: document.getElementById('emp-rol').value, correo: document.getElementById('emp-correo').value, 
            telefono: document.getElementById('emp-telefono').value, sueldo: document.getElementById('emp-sueldo').value, 
            horario_entrada: document.getElementById('emp-entrada').value, horario_salida: document.getElementById('emp-salida').value,
            contrasenia: nuevaPass
        });
        if (res.exito) { alert('✅ Actualizado'); resetEmpleado(); cargarPersonal(); } 
        else { alert('❌ ' + res.error); }
    };
}

function resetEmpleado() {
    document.getElementById('emp-nombre').value = '';
    document.getElementById('emp-apellido').value = '';
    document.getElementById('emp-rol').value = 'cajero';
    document.getElementById('emp-correo').value = '';
    document.getElementById('emp-telefono').value = '';
    document.getElementById('emp-sueldo').value = '0';
    document.getElementById('emp-entrada').value = '09:00';
    document.getElementById('emp-salida').value = '21:00';
    document.getElementById('emp-pass').value = '123456';
    const btn = document.getElementById('btn-agregar-empleado');
    btn.innerHTML = '➕ Agregar Empleado';
    btn.style.background = '#17a2b8';
    btn.onclick = agregarEmpleado;
    editandoEmpleadoId = null;
}

async function agregarEmpleado() {
    const nombre = document.getElementById('emp-nombre').value.trim();
    const apellido = document.getElementById('emp-apellido').value.trim();
    if (!nombre || !apellido) return alert('❌ Nombre y apellido requeridos');
    const res = await api('/spudys/api/gestion_personal.php?accion=agregar', { nombre, apellido, rol: document.getElementById('emp-rol').value, correo: document.getElementById('emp-correo').value, telefono: document.getElementById('emp-telefono').value, sueldo: document.getElementById('emp-sueldo').value, horario_entrada: document.getElementById('emp-entrada').value, horario_salida: document.getElementById('emp-salida').value, contrasenia: document.getElementById('emp-pass').value });
    if (res.exito) { alert('✅ Empleado agregado'); resetEmpleado(); cargarPersonal(); }
    else alert('❌ ' + res.error);
}

async function despedirPersonal(rol, id, nombre) {
    if (!confirm(`¿Despedir a ${nombre}?`)) return;
    const res = await api('/spudys/api/gestion_personal.php?accion=eliminar', { rol, id, nombre });
    if (res.exito) { alert('✅ Empleado despedido'); cargarPersonal(); }
}

// ============ REPORTES ANUALES ============
async function cargarReporteAnual() {
    const selector = document.getElementById('selector-anio');
    const anio = selector ? selector.value : new Date().getFullYear();
    
    const resumenDiv = document.getElementById('resultado-anual');
    const indicadoresDiv = document.getElementById('indicadores-clave');
    const tablaDiv = document.getElementById('tabla-mensual');
    const topDiv = document.getElementById('top-anual');
    const clientesDiv = document.getElementById('top-clientes');
    const comparativaDiv = document.getElementById('comparativa-mensual');
    
    if (resumenDiv) resumenDiv.innerHTML = '<div class="loading">Cargando...</div>';
    if (indicadoresDiv) indicadoresDiv.innerHTML = '<div class="loading">Cargando...</div>';
    if (tablaDiv) tablaDiv.innerHTML = '<div class="loading">Cargando...</div>';
    if (topDiv) topDiv.innerHTML = '<div class="loading">Cargando...</div>';
    if (clientesDiv) clientesDiv.innerHTML = '<div class="loading">Cargando...</div>';
    if (comparativaDiv) comparativaDiv.innerHTML = '<div class="loading">Cargando...</div>';
    
    try {
        const [resumen, indicadores, mensual, top, clientes, comparativa] = await Promise.all([
            api(`/spudys/api/reporte_anual.php?accion=resumen&anio=${anio}`),
            api(`/spudys/api/reporte_anual.php?accion=indicadores&anio=${anio}`),
            api(`/spudys/api/reporte_anual.php?accion=detalle_mensual&anio=${anio}`),
            api(`/spudys/api/reporte_anual.php?accion=top_productos&anio=${anio}`),
            api(`/spudys/api/reporte_anual.php?accion=top_clientes&anio=${anio}`),
            api(`/spudys/api/reporte_anual.php?accion=comparativa&anio=${anio}`)
        ]);
        
        if (resumen.exito && resumenDiv) {
            resumenDiv.innerHTML = `
                <div class="reporte-card" style="background: linear-gradient(135deg, #fff3e8, #ffe8e0);">
                    <div class="reporte-numero">$${parseFloat(resumen.total_anual).toFixed(2)}</div>
                    <div class="reporte-label">💰 Ventas Totales ${anio}</div>
                </div>
                <div class="reporte-card"><div class="reporte-numero">${resumen.total_pedidos}</div><div class="reporte-label">📊 Pedidos</div></div>
                <div class="reporte-card"><div class="reporte-numero">$${resumen.ticket_promedio}</div><div class="reporte-label">🎫 Ticket Promedio</div></div>
                <div class="reporte-card"><div class="reporte-numero">${resumen.mes_mas_vendido?.split(' ')[0] || 'N/A'}</div><div class="reporte-label">🏆 Mes Estrella</div></div>
            `;
        }
        
        if (indicadores.exito && indicadoresDiv) {
            indicadoresDiv.innerHTML = `
                <div class="reporte-card" style="background:#d4edda;"><div class="reporte-numero" style="color:#155724;">${indicadores.crecimiento}%</div><div class="reporte-label">📈 Crecimiento vs año anterior</div></div>
                <div class="reporte-card" style="background:#fff3cd;"><div class="reporte-numero" style="color:#856404;">${indicadores.meses_bajos}</div><div class="reporte-label">📉 Meses de baja</div></div>
                <div class="reporte-card" style="background:#cfe2ff;"><div class="reporte-numero" style="color:#084298;">${indicadores.meses_altos}</div><div class="reporte-label">📈 Meses de alta</div></div>
                <div class="reporte-card" style="background:#f8d7da;"><div class="reporte-numero" style="color:#721c24;">${indicadores.dia_mas_vendido || 'N/A'}</div><div class="reporte-label">⭐ Día estrella</div></div>
            `;
        }
        
        if (mensual.length && tablaDiv) {
            let totalAnual = mensual.reduce((s, m) => s + parseFloat(m.total), 0);
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>Mes</th><th>Ventas</th><th>Pedidos</th><th>Ticket</th><th>%</th></tr></thead><tbody>';
            mensual.forEach(m => {
                const pct = totalAnual > 0 ? ((parseFloat(m.total) / totalAnual) * 100).toFixed(1) : 0;
                html += `<tr><td><strong>${m.mes}</strong></td><td style="color:#28a745;">$${parseFloat(m.total).toFixed(2)}</td><td>${m.pedidos}</td><td>$${parseFloat(m.ticket_promedio).toFixed(2)}</td><td>${pct}%</td></tr>`;
            });
            html += `<tr style="background:#f8f9fa;font-weight:bold;"><td>TOTAL ${anio}</td><td style="color:#ff6b35;">$${totalAnual.toFixed(2)}</td><td>${mensual.reduce((s,m)=>s+parseInt(m.pedidos),0)}</td><td>$${(totalAnual/mensual.reduce((s,m)=>s+parseInt(m.pedidos),1)).toFixed(2)}</td><td>100%</td></tr></tbody></table></div>`;
            tablaDiv.innerHTML = html;
        }
        
        if (top.length && topDiv) {
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>#</th><th>Producto</th><th>Cantidad</th><th>Ingresos</th></tr></thead><tbody>';
            top.slice(0, 10).forEach((p, i) => {
                html += `<tr><td><strong>${i+1}</strong></td><td>${escapeHtml(p.producto)}</td><td>${p.total_vendido}</td><td style="color:#28a745;">$${parseFloat(p.ingresos).toFixed(2)}</td></tr>`;
            });
            html += '</tbody></table></div>';
            topDiv.innerHTML = html;
        }
        
        if (clientes.length && clientesDiv) {
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>#</th><th>Cliente</th><th>Pedidos</th><th>Total Gastado</th></tr></thead><tbody>';
            clientes.slice(0, 10).forEach((c, i) => {
                html += `<tr><td><strong>${i+1}</strong></td><td>${escapeHtml(c.cliente)}</td><td>${c.total_pedidos}</td><td style="color:#28a745;">$${parseFloat(c.total_gastado).toFixed(2)}</td></tr>`;
            });
            html += '</tbody></table></div>';
            clientesDiv.innerHTML = html;
        }
        
        if (comparativa.length && comparativaDiv) {
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>Mes</th><th>Año Anterior</th><th>Año Actual</th><th>Variación</th></tr></thead><tbody>';
            comparativa.forEach(m => {
                const variacion = m.variacion || 0;
                const color = variacion > 0 ? '#28a745' : (variacion < 0 ? '#dc3545' : '#6c757d');
                html += `<tr><td><strong>${m.mes_nombre}</strong></td><td>$${parseFloat(m.ventas_anio_anterior).toFixed(2)}</td><td style="color:#28a745;">$${parseFloat(m.ventas_anio_actual).toFixed(2)}</td><td style="color:${color};">${variacion > 0 ? '📈 +' + variacion + '%' : (variacion < 0 ? '📉 ' + variacion + '%' : '➡️ 0%')}</td></tr>`;
            });
            html += '</tbody></table></div>';
            comparativaDiv.innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// ============ EVENTOS E INICIALIZACIÓN ============
document.getElementById('btn-agregar-ingrediente').onclick = agregarIngrediente;
document.getElementById('btn-agregar-producto').onclick = agregarProducto;
document.getElementById('btn-agregar-empleado').onclick = agregarEmpleado;

const btnCargarAnual = document.getElementById('btn-cargar-anual');
if (btnCargarAnual) btnCargarAnual.onclick = cargarReporteAnual;

// Inicializar
cargarTopProductos();
cargarPedidosHora();
cargarInventario();
cargarMenu();
cargarPersonal();
cargarIngredientesSelect();

setTimeout(() => { 
    const btn = document.querySelector('#reportes .tab-btn');
    if (btn) cargarReporte('diario', btn);
}, 500);
</script>
</body>
</html>