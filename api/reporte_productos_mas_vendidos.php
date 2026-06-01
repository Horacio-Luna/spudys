<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

try {
    // Productos más vendidos de todos los tiempos
    $sql = "SELECT 
                dp.Descripcion AS producto,
                SUM(dp.Cantidad) AS total_vendido,
                SUM(dp.Cantidad * dp.Precio_unitario) AS ingresos
            FROM DetallePedidos dp
            JOIN Pedidos p ON dp.ID_pedido = p.ID_pedido
            WHERE p.Estado IN ('C', 'L', 'E')
            GROUP BY dp.Descripcion
            ORDER BY total_vendido DESC
            LIMIT 10";
    
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($productos, JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>