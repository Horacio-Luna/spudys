<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id_pedido = $data['id_pedido'] ?? 0;
$estado = $data['estado'] ?? 'L'; // L = Listo para entregar

if (!$id_pedido) {
    echo json_encode(['exito' => false, 'error' => 'ID de pedido requerido']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE Pedidos SET Estado = ? WHERE ID_pedido = ?");
    $stmt->execute([$estado, $id_pedido]);
    
    echo json_encode(['exito' => true, 'mensaje' => 'Pedido actualizado']);
} catch(PDOException $e) {
    echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
}
?>