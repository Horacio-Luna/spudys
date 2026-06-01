<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$id_pedido = $_GET['id_pedido'] ?? 0;

if (!$id_pedido) {
    echo json_encode(['error' => 'ID de pedido requerido']);
    exit;
}

try {
    // Obtener detalles del pedido con IDs de platillo
    $stmt = $pdo->prepare("
        SELECT dp.Cantidad, dp.Precio_unitario, dp.Descripcion as producto_nombre,
               (SELECT ID_platillo FROM Platillos WHERE Nombre = dp.Descripcion LIMIT 1) as ID_platillo
        FROM DetallePedidos dp
        WHERE dp.ID_pedido = ?
    ");
    $stmt->execute([$id_pedido]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($detalles, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>