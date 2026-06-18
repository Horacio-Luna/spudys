<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT p.ID_pedido, p.Estado, p.Fecha_pedido, 
           CONCAT(c.Nombre, ' ', c.Apellido) AS cliente,
           (SELECT SUM(Precio_unitario * Cantidad) FROM DetallePedidos WHERE ID_pedido = p.ID_pedido) AS total
    FROM Pedidos p
    LEFT JOIN Clientes c ON p.ID_cliente = c.ID_cliente
    WHERE p.Estado IN ('P', 'C', 'L')
    ORDER BY p.Fecha_pedido ASC
");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($pedidos);