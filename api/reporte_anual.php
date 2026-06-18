<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

$accion = $_GET['accion'] ?? '';
$anio = $_GET['anio'] ?? date('Y');

try {
    switch ($accion) {
        case 'resumen':
            $stmt = $pdo->prepare("
                SELECT 
                    COALESCE(SUM(pag.Monto), 0) as total_anual,
                    COUNT(DISTINCT ped.ID_pedido) as total_pedidos,
                    COALESCE(SUM(pag.Monto) / COUNT(DISTINCT ped.ID_pedido), 0) as ticket_promedio
                FROM Pagos pag
                JOIN Pedidos ped ON pag.ID_pedido = ped.ID_pedido
                WHERE YEAR(pag.Fecha_pago) = ?
            ");
            $stmt->execute([$anio]);
            $resumen = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $stmt = $pdo->prepare("
                SELECT MONTHNAME(Fecha_pago) as mes, SUM(Monto) as total
                FROM Pagos WHERE YEAR(Fecha_pago) = ?
                GROUP BY MONTH(Fecha_pago) ORDER BY total DESC LIMIT 1
            ");
            $stmt->execute([$anio]);
            $mesTop = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'exito' => true,
                'total_anual' => $resumen['total_anual'],
                'total_pedidos' => $resumen['total_pedidos'],
                'ticket_promedio' => round($resumen['ticket_promedio'], 2),
                'mes_mas_vendido' => $mesTop ? $mesTop['mes'] . ' - $' . number_format($mesTop['total'], 2) : 'Sin datos'
            ]);
            break;
            
        case 'indicadores':
            $anioAnterior = $anio - 1;
            $stmt = $pdo->prepare("
                SELECT COALESCE(SUM(Monto), 0) as total FROM Pagos WHERE YEAR(Fecha_pago) = ?
            ");
            $stmt->execute([$anio]);
            $totalActual = $stmt->fetchColumn();
            $stmt->execute([$anioAnterior]);
            $totalAnterior = $stmt->fetchColumn();
            
            $crecimiento = $totalAnterior > 0 ? round((($totalActual - $totalAnterior) / $totalAnterior) * 100, 1) : 0;
            
            $stmt = $pdo->prepare("
                SELECT MONTH(Fecha_pago) as mes, SUM(Monto) as total
                FROM Pagos WHERE YEAR(Fecha_pago) = ?
                GROUP BY MONTH(Fecha_pago)
            ");
            $stmt->execute([$anio]);
            $ventasMensuales = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $promedio = array_sum(array_column($ventasMensuales, 'total')) / max(1, count($ventasMensuales));
            
            $mesesAltos = count(array_filter($ventasMensuales, fn($m) => $m['total'] > $promedio));
            $mesesBajos = count($ventasMensuales) - $mesesAltos;
            
            $stmt = $pdo->prepare("
                SELECT DATE(Fecha_pago) as fecha, SUM(Monto) as total
                FROM Pagos WHERE YEAR(Fecha_pago) = ?
                GROUP BY DATE(Fecha_pago) ORDER BY total DESC LIMIT 1
            ");
            $stmt->execute([$anio]);
            $diaTop = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'exito' => true,
                'crecimiento' => $crecimiento,
                'meses_altos' => $mesesAltos,
                'meses_bajos' => $mesesBajos,
                'dia_mas_vendido' => $diaTop ? date('d/m/Y', strtotime($diaTop['fecha'])) . ' ($' . number_format($diaTop['total'], 2) . ')' : 'Sin datos'
            ]);
            break;
            
        case 'detalle_mensual':
            $stmt = $pdo->prepare("
                SELECT 
                    MONTHNAME(pag.Fecha_pago) as mes,
                    MONTH(pag.Fecha_pago) as num_mes,
                    COALESCE(SUM(pag.Monto), 0) as total,
                    COUNT(DISTINCT ped.ID_pedido) as pedidos,
                    COALESCE(SUM(pag.Monto) / COUNT(DISTINCT ped.ID_pedido), 0) as ticket_promedio
                FROM Pagos pag
                JOIN Pedidos ped ON pag.ID_pedido = ped.ID_pedido
                WHERE YEAR(pag.Fecha_pago) = ?
                GROUP BY MONTH(pag.Fecha_pago)
                ORDER BY num_mes ASC
            ");
            $stmt->execute([$anio]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'top_productos':
            $stmt = $pdo->prepare("
                SELECT 
                    dp.Descripcion as producto,
                    SUM(dp.Cantidad) as total_vendido,
                    SUM(dp.Cantidad * dp.Precio_unitario) as ingresos
                FROM DetallePedidos dp
                JOIN Pedidos p ON dp.ID_pedido = p.ID_pedido
                WHERE YEAR(p.Fecha_pedido) = ? AND p.Estado IN ('C', 'L', 'E')
                GROUP BY dp.Descripcion
                ORDER BY ingresos DESC
                LIMIT 10
            ");
            $stmt->execute([$anio]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'top_clientes':
            $stmt = $pdo->prepare("
                SELECT 
                    CONCAT(c.Nombre, ' ', c.Apellido) as cliente,
                    COUNT(DISTINCT p.ID_pedido) as total_pedidos,
                    SUM(pag.Monto) as total_gastado,
                    AVG(pag.Monto) as ticket_promedio
                FROM Clientes c
                JOIN Pedidos p ON c.ID_cliente = p.ID_cliente
                JOIN Pagos pag ON p.ID_pedido = pag.ID_pedido
                WHERE YEAR(pag.Fecha_pago) = ? AND p.Estado IN ('C', 'L', 'E')
                GROUP BY c.ID_cliente
                ORDER BY total_gastado DESC
                LIMIT 10
            ");
            $stmt->execute([$anio]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'comparativa':
            $anioAnterior = $anio - 1;
            $stmt = $pdo->prepare("
                SELECT 
                    m.mes_num,
                    m.mes_nombre,
                    COALESCE(a.total, 0) as ventas_anio_anterior,
                    COALESCE(b.total, 0) as ventas_anio_actual,
                    CASE 
                        WHEN COALESCE(a.total, 0) > 0 THEN ROUND(((COALESCE(b.total, 0) - COALESCE(a.total, 0)) / COALESCE(a.total, 0)) * 100, 1)
                        ELSE 0
                    END as variacion
                FROM (
                    SELECT 1 as mes_num, 'Enero' as mes_nombre UNION SELECT 2, 'Febrero' UNION SELECT 3, 'Marzo'
                    UNION SELECT 4, 'Abril' UNION SELECT 5, 'Mayo' UNION SELECT 6, 'Junio'
                    UNION SELECT 7, 'Julio' UNION SELECT 8, 'Agosto' UNION SELECT 9, 'Septiembre'
                    UNION SELECT 10, 'Octubre' UNION SELECT 11, 'Noviembre' UNION SELECT 12, 'Diciembre'
                ) m
                LEFT JOIN (SELECT MONTH(Fecha_pago) as mes, SUM(Monto) as total FROM Pagos WHERE YEAR(Fecha_pago) = ? GROUP BY MONTH(Fecha_pago)) a ON m.mes_num = a.mes
                LEFT JOIN (SELECT MONTH(Fecha_pago) as mes, SUM(Monto) as total FROM Pagos WHERE YEAR(Fecha_pago) = ? GROUP BY MONTH(Fecha_pago)) b ON m.mes_num = b.mes
                ORDER BY m.mes_num
            ");
            $stmt->execute([$anioAnterior, $anio]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        default:
            echo json_encode(['error' => 'Acción no válida']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>