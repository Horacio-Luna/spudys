<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

try {
    $sql = "SELECT HOUR(Fecha_pedido) AS hora, COUNT(*) AS cantidad_pedidos FROM Pedidos WHERE DATE(Fecha_pedido) = CURDATE() GROUP BY HOUR(Fecha_pedido) ORDER BY hora ASC";
    $stmt = $pdo->query($sql);
    $horas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $resultado = [];
    for ($i = 10; $i <= 23; $i++) {
        $encontrado = false;
        foreach ($horas as $h) {
            if ($h['hora'] == $i) { $resultado[] = $h; $encontrado = true; break; }
        }
        if (!$encontrado) $resultado[] = ['hora' => $i, 'cantidad_pedidos' => 0];
    }
    echo json_encode($resultado);
} catch (Exception $e) {
    echo json_encode([]);
}
?>  