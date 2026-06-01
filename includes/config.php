<?php
session_start();
$host = 'localhost';
$dbname = 'spudys_db';
$user = 'root';
$pass = ''; // En XAMPP por defecto vacío

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para verificar autenticación
function verificarSesion($rolPermitido = null) {
    if (!isset($_SESSION['usuario'])) {
        header('Location: /spudys/vistas/login.php');
        exit;
    }
    if ($rolPermitido && $_SESSION['usuario']['rol'] != $rolPermitido) {
        header('Location: /spudys/vistas/login.php?error=Acceso no autorizado');
        exit;
    }
}
?>