<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$id_cajero = $data['id_cajero'] ?? 0;

if (!$id_cajero) {
    echo json_encode(['exito' => false, 'error' => 'ID de cajero requerido']);
    exit;
}

try {
    // Obtener resumen del día
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT p.ID_pedido) AS total_pedidos,
            COALESCE(SUM(pag.Monto), 0) AS total_ventas,
            COALESCE(SUM(CASE WHEN pag.Tipo_de_pago = 'E' THEN pag.Monto ELSE 0 END), 0) AS efectivo,
            COALESCE(SUM(CASE WHEN pag.Tipo_de_pago = 'T' THEN pag.Monto ELSE 0 END), 0) AS tarjeta,
            COALESCE(SUM(CASE WHEN pag.Tipo_de_pago = 'Q' THEN pag.Monto ELSE 0 END), 0) AS qr
        FROM Pagos pag
        JOIN Pedidos p ON pag.ID_pedido = p.ID_pedido
        WHERE pag.ID_cajero = ? AND DATE(pag.Fecha_pago) = CURDATE()
    ");
    $stmt->execute([$id_cajero]);
    $resumen = $stmt->fetch(PDO::FETCH_ASSOC);
    // Guardar cierre de caja
$stmtGuardar = $pdo->prepare("
    INSERT INTO cierres_caja (
        ID_cajero,
        Fecha,
        Hora_cierre,
        Total_ventas,
        Efectivo,
        Tarjeta,
        QR,
        Cantidad_pedidos
    )
    VALUES (
        ?,
        CURDATE(),
        NOW(),
        ?,
        ?,
        ?,
        ?,
        ?
    )
");

$stmtGuardar->execute([
    $id_cajero,
    $resumen['total_ventas'],
    $resumen['efectivo'],
    $resumen['tarjeta'],
    $resumen['qr'],
    $resumen['total_pedidos']
]);
    
    echo json_encode([
        'exito' => true,
        'resumen' => $resumen
    ]);
} catch(PDOException $e) {
    echo json_encode(['exito' => false, 'error' => $e->getMessage(),'id_cajero' => $id_cajero, 'fecha' => date('Y-m-d')]);
    exit;
}
?>