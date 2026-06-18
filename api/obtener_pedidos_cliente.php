<?php
require_once '../includes/config.php';

$id_cliente = $_SESSION['usuario']['id'];

$stmt = $pdo->prepare("
SELECT
    p.ID_pedido,
    p.Fecha_pedido,
    p.Estado,
    COALESCE(SUM(dp.Cantidad * dp.Precio_unitario),0) AS Total
FROM pedidos p
INNER JOIN detallepedidos dp
ON p.ID_pedido = dp.ID_pedido
WHERE p.ID_cliente = ?
GROUP BY p.ID_pedido
ORDER BY p.Fecha_pedido DESC
");

$stmt->execute([$id_cliente]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));