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
    const data = await api(`../api/reporte_ventas.php?tipo=${p}`);
    const container = document.getElementById('resultado-reporte');
    if (!container) return;
    container.innerHTML = data.exito ? `
        <div class="reporte-card"><div class="reporte-numero">$${parseFloat(data.total_ventas).toFixed(2)}</div><div>💰 Total Ventas</div></div>
        <div class="reporte-card"><div class="reporte-numero">${data.transacciones}</div><div>📊 Transacciones</div></div>
        <div class="reporte-card"><div class="reporte-numero">${p === 'diario' ? 'Hoy' : (p === 'semanal' ? 'Semana' : 'Mes')}</div><div>📅 Período</div></div>
    ` : `<div class="loading">❌ Error</div>`;
}

async function cargarTopProductos() {
    const data = await api('../api/reporte_productos_mas_vendidos.php');
    const cont = document.getElementById('top-productos');
    if (!cont) return;
    if (!data.length) { cont.innerHTML = '<div class="loading">📭 Sin ventas</div>'; return; }
    cont.innerHTML = `<table class="tabla-reporte"><thead><tr style="background:#ff6b35;color:white"><th>Producto</th><th>Cantidad</th><th>Ingresos</th></tr></thead><tbody>${data.map(p => `<tr><td><strong>${escapeHtml(p.producto)}</strong></td><td style="text-align:center">${p.total_vendido}</td><td style="color:#28a745; font-weight:bold">$${p.ingresos}</td></tr>`).join('')}</tbody></table>`;
}

async function cargarPedidosHora() {
    const data = await api('../api/reporte_pedidos_por_hora.php');
    const cont = document.getElementById('pedidos-hora');
    if (!cont) return;
    if (!data.length) { cont.innerHTML = '<div class="loading">📭 Sin pedidos</div>'; return; }
    const maxPedidos = Math.max(...data.map(h => h.cantidad_pedidos), 1);
    cont.innerHTML = `<table class="tabla-reporte"><thead><tr style="background:#ff6b35;color:white"><th>Hora</th><th>Pedidos</th></tr></thead><tbody>${data.map(h => {
        const barWidth = (h.cantidad_pedidos / maxPedidos) * 100;
        return `<tr>
                <td style="width:80px"><strong>${h.hora}:00 - ${h.hora + 1}:00</strong></td>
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
    const data = await api('../api/gestion_inventario.php?accion=listar');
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
        const res = await api('../api/gestion_inventario.php?accion=actualizar_nombre', { id_ingrediente: id, nombre: document.getElementById('nuevo-ingrediente-nombre').value, stock: document.getElementById('nuevo-ingrediente-stock').value });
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
    const res = await api('../api/gestion_inventario.php?accion=agregar', { nombre, stock });
    if (res.exito) { resetInventario(); cargarInventario(); cargarIngredientesSelect(); }
}

async function eliminarIngrediente(id, nombre) {
    if (!confirm(`¿Eliminar ${nombre}?`)) return;
    const res = await api('../api/gestion_inventario.php?accion=eliminar', { id_ingrediente: id });
    if (res.exito) { alert('✅ Eliminado'); cargarInventario(); cargarMenu(); }
}

// ============ MENÚ ============
async function cargarIngredientesSelect() {
    listaIngredientesGlobal = await api('../api/gestion_inventario.php?accion=listar') || [];
}

async function cargarMenu() {
    if (agregandoFlag) return;
    agregandoFlag = true;
    const productos = await api('../api/gestion_menu.php?accion=listar');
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
                <button onclick="editarProducto(${p.ID_platillo}, '${escapeHtml(p.Nombre)}', ${p.Precio}, '${escapeHtml(p.Descripcion || '')}','${escapeHtml(p.imagen)}')" class="btn-editar">✏️ Editar</button>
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
        const resImg = await fetch('../api/subir_imagen.php', { method: 'POST', body: formData });
        const dataImg = await resImg.json();
        if (dataImg.exito) nombreImagen = dataImg.nombre_archivo;
    }

    const res = await api('../api/gestion_menu.php?accion=agregar', { nombre, precio, descripcion, id_administrador: 1, imagen: nombreImagen });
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

function editarProducto(id, nombre, precio, descripcion, imagen) {
    console.log("Imagen recibida", imagen);
    editandoProductoId = id;
    let imagen_actual = imagen;
    
    document.getElementById('prod-nombre').value = nombre;
    document.getElementById('prod-precio').value = precio;
    document.getElementById('prod-descripcion').value = descripcion;

    const btn = document.getElementById('btn-agregar-producto');
    btn.innerHTML = '✏️ Actualizar Producto';
    btn.style.background = '#ffc107';
    
    // Cambiamos el comportamiento al hacer clic en Actualizar
    btn.onclick = async () => {
        const fileInput = document.getElementById('prod-imagen');
        
        // 1. Verificar si el usuario seleccionó una NUEVA imagen para editar
        if (fileInput && fileInput.files.length > 0) {
            const formData = new FormData();
            formData.append('imagen', fileInput.files[0]);
            
            try {
                // Subimos la nueva imagen primero
                const resImg = await fetch('../api/subir_imagen.php', { method: 'POST', body: formData });
                const dataImg = await resImg.json();
                
                if (dataImg.exito) {
                    // Si se subió con éxito, actualizamos nuestra variable con el nuevo nombre generado
                    imagen_actual = dataImg.nombre_archivo;
                } else {
                    alert('❌ Error al subir la nueva imagen: ' + dataImg.error);
                    return; // Detenemos la ejecución si falló la subida
                }
            } catch (error) {
                alert('❌ Error de conexión al subir la imagen');
                return;
            }
        }

        // 2. Enviar todos los datos actualizados a la API
        const res = await api('../api/gestion_menu.php?accion=actualizar', { 
            id_platillo: id,                                                               
            nombre: document.getElementById('prod-nombre').value,                                                                 
            precio: parseFloat(document.getElementById('prod-precio').value),                                                            
            descripcion: document.getElementById('prod-descripcion').value,
            imagen: imagen_actual // <--- Aquí irá el nuevo nombre (si se cambió) o el anterior (si no se tocó)
        });

        if (res.exito) { 
            alert('✅ Actualizado con éxito'); 
            resetProducto(); 
            
            // Limpiar el input de la imagen y ocultar la vista previa
            if (fileInput) fileInput.value = '';
            const vistaPrevia = document.getElementById('vista-previa');
            if (vistaPrevia) vistaPrevia.style.display = 'none';
            
            cargarMenu(); // Recargar la tabla para ver los cambios inmediatos
        } else {
            alert('❌ ' + res.error);
        }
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
    const data = await api(`../api/gestion_menu.php?accion=obtener&id=${id}`);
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
    const res = await api('../api/gestion_menu.php?accion=actualizar_ingredientes', { id_platillo: productoEnEdicion, ingredientes });
    if (res.exito) { alert('✅ Ingredientes guardados'); document.getElementById('editar-ingredientes-panel').style.display = 'none'; productoEnEdicion = null; cargarMenu(); }
};

document.getElementById('btn-cancelar-edicion').onclick = () => {
    document.getElementById('editar-ingredientes-panel').style.display = 'none';
    productoEnEdicion = null;
};

async function eliminarProducto(id) {
    if (!confirm('¿Eliminar producto?')) return;
    const res = await api('../api/gestion_menu.php?accion=eliminar', { id_platillo: id });
    if (res.exito) { alert('✅ Eliminado'); cargarMenu(); }
}

// Vista previa de imagen
const prodImagen = document.getElementById('prod-imagen');
if (prodImagen) {
    prodImagen.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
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
    const data = await api('../api/gestion_personal.php?accion=listar');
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
    const res = await api('../api/gestion_personal.php?accion=actualizar', { rol, id, sueldo: document.getElementById(`sueldo-${id}-${rol}`).value, horario_entrada: document.getElementById(`entrada-${id}-${rol}`).value, horario_salida: document.getElementById(`salida-${id}-${rol}`).value });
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
        const res = await api('../api/gestion_personal.php?accion=actualizar_completo', {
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
    const res = await api('../api/gestion_personal.php?accion=agregar', { nombre, apellido, rol: document.getElementById('emp-rol').value, correo: document.getElementById('emp-correo').value, telefono: document.getElementById('emp-telefono').value, sueldo: document.getElementById('emp-sueldo').value, horario_entrada: document.getElementById('emp-entrada').value, horario_salida: document.getElementById('emp-salida').value, contrasenia: document.getElementById('emp-pass').value });
    if (res.exito) { alert('✅ Empleado agregado'); resetEmpleado(); cargarPersonal(); }
    else alert('❌ ' + res.error);
}

async function despedirPersonal(rol, id, nombre) {
    if (!confirm(`¿Despedir a ${nombre}?`)) return;
    const res = await api('../api/gestion_personal.php?accion=eliminar', { rol, id, nombre });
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
            api(`../api/reporte_anual.php?accion=resumen&anio=${anio}`),
            api(`../api/reporte_anual.php?accion=indicadores&anio=${anio}`),
            api(`../api/reporte_anual.php?accion=detalle_mensual&anio=${anio}`),
            api(`../api/reporte_anual.php?accion=top_productos&anio=${anio}`),
            api(`../api/reporte_anual.php?accion=top_clientes&anio=${anio}`),
            api(`../api/reporte_anual.php?accion=comparativa&anio=${anio}`)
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
            html += `<tr style="background:#f8f9fa;font-weight:bold;"><td>TOTAL ${anio}</td><td style="color:#ff6b35;">$${totalAnual.toFixed(2)}</td><td>${mensual.reduce((s, m) => s + parseInt(m.pedidos), 0)}</td><td>$${(totalAnual / mensual.reduce((s, m) => s + parseInt(m.pedidos), 1)).toFixed(2)}</td><td>100%</td></tr></tbody></table></div>`;
            tablaDiv.innerHTML = html;
        }

        if (top.length && topDiv) {
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>#</th><th>Producto</th><th>Cantidad</th><th>Ingresos</th></tr></thead><tbody>';
            top.slice(0, 10).forEach((p, i) => {
                html += `<tr><td><strong>${i + 1}</strong></td><td>${escapeHtml(p.producto)}</td><td>${p.total_vendido}</td><td style="color:#28a745;">$${parseFloat(p.ingresos).toFixed(2)}</td></tr>`;
            });
            html += '</tbody></table></div>';
            topDiv.innerHTML = html;
        }

        if (clientes.length && clientesDiv) {
            let html = '<div style="overflow-x:auto;"><table style="width:100%; font-size:13px;"><thead><tr style="background:#ff6b35;color:white;"><th>#</th><th>Cliente</th><th>Pedidos</th><th>Total Gastado</th></tr></thead><tbody>';
            clientes.slice(0, 10).forEach((c, i) => {
                html += `<tr><td><strong>${i + 1}</strong></td><td>${escapeHtml(c.cliente)}</td><td>${c.total_pedidos}</td><td style="color:#28a745;">$${parseFloat(c.total_gastado).toFixed(2)}</td></tr>`;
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