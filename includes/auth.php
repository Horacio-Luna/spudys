<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Buscar en todas las tablas de usuarios
    $tables = [
        ['table' => 'Clientes', 'id_col' => 'ID_cliente', 'rol' => 'cliente'],
        ['table' => 'Cajeros', 'id_col' => 'ID_cajero', 'rol' => 'cajero'],
        ['table' => 'Cocineros', 'id_col' => 'ID_cocinero', 'rol' => 'cocinero'],
        ['table' => 'Administradores', 'id_col' => 'ID_administrador', 'rol' => 'admin']
    ];
    
    $user = null;
    
    foreach ($tables as $t) {
        $stmt = $pdo->prepare("SELECT * FROM {$t['table']} WHERE Correo = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && $result['Contrasenia'] === $password) {
            $user = [
                'id' => $result[$t['id_col']],
                'rol' => $t['rol'],
                'nombre' => $result['Nombre'] . ' ' . ($result['Apellido'] ?? ''),
                'email' => $result['Correo']
            ];
            break;
        }
    }
    
    if ($user) {
        $_SESSION['usuario'] = $user;
        
        // Redirigir según rol
        switch ($user['rol']) {
            case 'cliente': header('Location: ../vistas/cliente.php'); break;
            case 'cajero': header('Location: ../vistas/cajero.php'); break;
            case 'cocinero': header('Location: ../vistas/cocinero.php'); break;
            case 'admin': header('Location: ../vistas/admin.php'); break;
        }
        exit;
    } else {
        header('Location: ../vistas/login.php?error=Credenciales incorrectas');
        exit;
    }
}