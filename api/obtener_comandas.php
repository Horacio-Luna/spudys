<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

try {
    // Obtener pedidos con estado 'C' (Pagado/En preparación)
    $stmt = $pdo->query("
        SELECT 
            p.ID_pedido, 
            GROUP_CONCAT(CONCAT(dp.Cantidad, 'x ', dp.Descripcion) SEPARATOR ', ') AS detalle,
            p.Fecha_pedido,
            (SELECT SUM(Monto) FROM Pagos WHERE ID_pedido = p.ID_pedido) AS total_pagado
        FROM Pedidos p 
        LEFT JOIN DetallePedidos dp ON p.ID_pedido = dp.ID_pedido 
        WHERE p.Estado = 'C'
        GROUP BY p.ID_pedido 
        ORDER BY p.Fecha_pedido ASC
    ");
    $comandas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($comandas);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>