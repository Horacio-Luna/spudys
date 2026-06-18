<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

$accion = $_GET['accion'] ?? '';
$data = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    switch ($accion) {
        case 'listar':
            echo json_encode($pdo->query("SELECT ID_ingrediente, Nombre, Stock FROM Ingredientes ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        case 'agregar':
            $stmt = $pdo->prepare("INSERT INTO Ingredientes (Nombre, Stock) VALUES (?, ?)");
            $stmt->execute([trim($data['nombre']), $data['stock'] ?? 0]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'actualizar':
            $stmt = $pdo->prepare("UPDATE Ingredientes SET Stock = ? WHERE ID_ingrediente = ?");
            $stmt->execute([$data['stock'], $data['id_ingrediente']]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'actualizar_nombre':
            $stmt = $pdo->prepare("UPDATE Ingredientes SET Nombre = ?, Stock = ? WHERE ID_ingrediente = ?");
            $stmt->execute([$data['nombre'], $data['stock'], $data['id_ingrediente']]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'eliminar':
            $pdo->prepare("DELETE FROM Producto_Ingredientes WHERE ID_ingrediente = ?")->execute([$data['id_ingrediente']]);
            $pdo->prepare("DELETE FROM Ingredientes WHERE ID_ingrediente = ?")->execute([$data['id_ingrediente']]);
            echo json_encode(['exito' => true]);
            break;
            
        default:
            echo json_encode(['error' => 'Acción no válida: ' . $accion]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>