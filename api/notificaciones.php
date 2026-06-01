<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$tipo = $_GET['tipo'] ?? 'todas';
$notificaciones = [];

// Stock bajo
if ($tipo == 'todas' || $tipo == 'stock') {
    $stmt = $pdo->query("SELECT Nombre, Stock FROM Ingredientes WHERE Stock < 10");
    $stockBajo = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($stockBajo as $item) {
        $notificaciones[] = [
            'tipo' => 'stock',
            'mensaje' => "⚠️ Stock bajo: {$item['Nombre']} (quedan {$item['Stock']} unidades)",
            'gravedad' => $item['Stock'] < 5 ? 'alta' : 'media'
        ];
    }
}

// Nuevos pedidos pendientes (para cocina)
if ($tipo == 'todas' || $tipo == 'pedidos') {
    $stmt = $pdo->query("SELECT COUNT(*) as nuevos FROM Pedidos WHERE Estado = 'C' AND DATE(Fecha_pedido) = CURDATE()");
    $nuevos = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($nuevos['nuevos'] > 0) {
        $notificaciones[] = [
            'tipo' => 'pedido',
            'mensaje' => "🍔 {$nuevos['nuevos']} pedido(s) nuevo(s) en cocina",
            'gravedad' => 'media'
        ];
    }
}

echo json_encode($notificaciones);