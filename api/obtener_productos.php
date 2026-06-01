<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$stmt = $pdo->query("SELECT ID_platillo, Nombre, Precio, Descripcion FROM Platillos WHERE 1");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($productos);