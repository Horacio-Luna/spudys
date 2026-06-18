<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("INSERT INTO Clientes (Nombre, Apellido, Telefono, Correo, Contrasenia) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$data['nombre'], $data['apellido'], $data['telefono'], $data['correo'], $data['contrasenia']]);
echo json_encode(['id_cliente' => $pdo->lastInsertId()]);