<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre)) $errores[] = 'El nombre es requerido';
    if (empty($apellido)) $errores[] = 'El apellido es requerido';
    if (empty($email)) $errores[] = 'El correo es requerido';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'Correo electrónico inválido';
    if (empty($password)) $errores[] = 'La contraseña es requerida';
    if (strlen($password) < 6) $errores[] = 'La contraseña debe tener al menos 6 caracteres';
    if ($password !== $confirm_password) $errores[] = 'Las contraseñas no coinciden';
    
    // Verificar si el correo ya existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Clientes WHERE Correo = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $errores[] = 'El correo electrónico ya está registrado';
    }
    
    if (!empty($errores)) {
        $error_msg = implode(', ', $errores);
        header("Location: /spudys/vistas/registro.php?error=" . urlencode($error_msg));
        exit;
    }
    
    // Insertar nuevo cliente (contraseña en texto plano para demo)
    $stmt = $pdo->prepare("INSERT INTO Clientes (Nombre, Apellido, Correo, Telefono, Contrasenia) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $apellido, $email, $telefono, $password]);
    
    // Redirigir al login con mensaje de éxito
    header("Location: /spudys/vistas/login.php?success=Cuenta creada exitosamente. Ahora puedes iniciar sesión.");
    exit;
} else {
    header("Location: /spudys/vistas/registro.php");
    exit;
}
?>