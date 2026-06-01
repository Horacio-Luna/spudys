<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['exito' => false, 'error' => 'Método no permitido']);
    exit;
}

// Ruta correcta para Spudys (con S mayúscula)
$carpeta_destino = $_SERVER['DOCUMENT_ROOT'] . '/Spudys/assets/img/productos/';

// Crear carpeta si no existe
if (!file_exists($carpeta_destino)) {
    mkdir($carpeta_destino, 0777, true);
}

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
    $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($extension, $extensiones_permitidas)) {
        echo json_encode(['exito' => false, 'error' => 'Formato no permitido. Use JPG, PNG o GIF']);
        exit;
    }
    
    $nombre_archivo = uniqid() . '.' . $extension;
    $ruta_destino = $carpeta_destino . $nombre_archivo;
    
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
        echo json_encode(['exito' => true, 'nombre_archivo' => $nombre_archivo]);
    } else {
        echo json_encode(['exito' => false, 'error' => 'Error al mover el archivo']);
    }
} else {
    $error = $_FILES['imagen']['error'] ?? 'No se recibió archivo';
    echo json_encode(['exito' => false, 'error' => 'Error: ' . $error]);
}
?>