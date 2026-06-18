<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

$id_pedido = $data['id_pedido'] ?? 0;

try {
    $pdo->beginTransaction();
    
    // Obtener productos del pedido para devolver stock
    $stmt = $pdo->prepare("
        SELECT dp.Cantidad, p.ID_ingrediente 
        FROM DetallePedidos dp
        JOIN Platillos p ON dp.ID_menu = p.ID_platillo
        WHERE dp.ID_pedido = ?
    ");
    $stmt->execute([$id_pedido]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $item) {
        if ($item['ID_ingrediente']) {
            $stmtStock = $pdo->prepare("UPDATE Ingredientes SET Stock = Stock + ? WHERE ID_ingrediente = ?");
            $stmtStock->execute([$item['Cantidad'], $item['ID_ingrediente']]);
        }
    }
    
    // Cambiar estado a cancelado
    $stmt = $pdo->prepare("UPDATE Pedidos SET Estado = 'X' WHERE ID_pedido = ?");
    $stmt->execute([$id_pedido]);
    
    $pdo->commit();
    echo json_encode(['exito' => true]);
} catch(Exception $e) {
    $pdo->rollBack();
    echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
}