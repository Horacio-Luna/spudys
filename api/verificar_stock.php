<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$id_platillo = $_GET['id_platillo'] ?? 0;
$cantidad = $_GET['cantidad'] ?? 1;

$stmt = $pdo->prepare("
    SELECT i.Stock, i.Nombre 
    FROM Ingredientes i
    JOIN Platillos p ON p.ID_ingrediente = i.ID_ingrediente
    WHERE p.ID_platillo = ?
");
$stmt->execute([$id_platillo]);
$stock = $stmt->fetch(PDO::FETCH_ASSOC);

if ($stock && $stock['Stock'] >= $cantidad) {
    echo json_encode(['disponible' => true, 'stock' => $stock['Stock']]);
} else {
    echo json_encode(['disponible' => false, 'mensaje' => 'Stock insuficiente de ' . ($stock['Nombre'] ?? 'ingredientes')]);
}