<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$rol = $_SESSION['usuario']['rol'];
$id = $_SESSION['usuario']['id'];
$nueva_contrasenia = $data['nueva_contrasenia'] ?? '';
$nombre = $data['nombre'] ?? '';
$telefono = $data['telefono'] ?? '';

try {
    if ($nueva_contrasenia) {
        $tabla = $rol == 'cliente' ? 'Clientes' : ($rol == 'cajero' ? 'Cajeros' : ($rol == 'cocinero' ? 'Cocineros' : 'Administradores'));
        $id_columna = $rol == 'cliente' ? 'ID_cliente' : ($rol == 'cajero' ? 'ID_cajero' : ($rol == 'cocinero' ? 'ID_cocinero' : 'ID_administrador'));
        $stmt = $pdo->prepare("UPDATE $tabla SET Contrasenia = ? WHERE $id_columna = ?");
        $stmt->execute([$nueva_contrasenia, $id]);
    }
    echo json_encode(['exito' => true]);
} catch(Exception $e) {
    echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
}