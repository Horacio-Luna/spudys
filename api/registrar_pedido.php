<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['items']) || empty($data['items'])) {
    echo json_encode(['exito' => false, 'error' => 'No hay productos en el pedido']);
    exit;
}

if (!isset($data['metodo_pago'])) {
    echo json_encode(['exito' => false, 'error' => 'Se requiere seleccionar un método de pago']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    $id_cliente = $data['id_cliente'] ?? null;
    $id_cajero = $data['id_cajero'] ?? null;
    $metodo_pago = $data['metodo_pago'];
    $total = 0;
    
    // Verificar stock de TODOS los productos y sus ingredientes
    foreach ($data['items'] as $item) {
        $verificacion = verificarStockProducto($pdo, $item['id'], $item['cantidad']);
        if (!$verificacion['disponible']) {
            throw new Exception("Stock insuficiente: {$verificacion['faltante']}. Disponible: {$verificacion['stock_actual']}, Necesario: {$verificacion['necesario']}");
        }
    }
    
    // Crear pedido con estado 'C' (Pagado/En preparación)
    $stmt = $pdo->prepare("INSERT INTO Pedidos (ID_cliente, Estado) VALUES (?, 'C')");
    $stmt->execute([$id_cliente]);
    $id_pedido = $pdo->lastInsertId();
    
    // Insertar detalles y descontar stock de cada ingrediente
    foreach ($data['items'] as $item) {
        $stmtP = $pdo->prepare("SELECT Precio, Nombre FROM Platillos WHERE ID_platillo = ?");
        $stmtP->execute([$item['id']]);
        $producto = $stmtP->fetch(PDO::FETCH_ASSOC);
        
        if (!$producto) {
            throw new Exception("Producto no encontrado");
        }
        
        $subtotal = $producto['Precio'] * $item['cantidad'];
        $total += $subtotal;
        
        $stmtDet = $pdo->prepare("INSERT INTO DetallePedidos (ID_pedido, Cantidad, Precio_unitario, Descripcion) VALUES (?, ?, ?, ?)");
        $stmtDet->execute([$id_pedido, $item['cantidad'], $producto['Precio'], $producto['Nombre']]);
        
        // Descontar stock de TODOS los ingredientes del producto
        $descuentoExitoso = descontarStockProducto($pdo, $item['id'], $item['cantidad']);
        if (!$descuentoExitoso) {
            throw new Exception("Error al descontar stock de ingredientes para {$producto['Nombre']}");
        }
    }
    
    // Registrar el pago
    $stmtPago = $pdo->prepare("INSERT INTO Pagos (ID_cajero, ID_pedido, Monto, Tipo_de_pago, Estado) VALUES ( ?,?, ?, ?, 'C')");
    $stmtPago->execute([$id_cajero, $id_pedido, $total, $metodo_pago]);
    
    $pdo->commit();
    
    echo json_encode([
        'exito' => true, 
        'id_pedido' => $id_pedido, 
        'total' => $total,
        'mensaje' => 'Pedido pagado y enviado a cocina'
    ]);
    
} catch(Exception $e) {
    $pdo->rollBack();
    echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
}
?>