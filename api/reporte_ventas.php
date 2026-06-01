<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

$tipo = $_GET['tipo'] ?? 'diario';

try {
    switch ($tipo) {
        case 'diario':
            // Ventas de hoy
            $filtro = "DATE(Fecha_pago) = CURDATE()";
            break;
        case 'semanal':
            // Ventas de los últimos 7 días (incluyendo hoy)
            $filtro = "Fecha_pago >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case 'mensual':
            // Ventas del mes actual
            $filtro = "MONTH(Fecha_pago) = MONTH(CURDATE()) AND YEAR(Fecha_pago) = YEAR(CURDATE())";
            break;
        default:
            $filtro = "DATE(Fecha_pago) = CURDATE()";
    }
    
    $sql = "SELECT COALESCE(SUM(Monto), 0) as total_ventas, COUNT(*) as transacciones FROM Pagos WHERE $filtro";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'exito' => true,
        'total_ventas' => floatval($result['total_ventas']),
        'transacciones' => intval($result['transacciones']),
        'periodo' => $tipo
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'exito' => false,
        'error' => $e->getMessage(),
        'total_ventas' => 0,
        'transacciones' => 0
    ]);
}
?>