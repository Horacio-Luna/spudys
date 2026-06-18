<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/estilos_login.css">
    <title>Spudy's - Iniciar Sesión</title>
</head>
<body>
<div class="login-container">
    <div class="login-header">
            <img src="../assets/img/logo.jpg" alt="logo">
        <h1>Spudy's</h1>
        <p>Sistema de Ventas - Comida Rápida</p>
    </div>
    
    <div class="login-body">
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                ⚠️ <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                ✅ <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        
        <form action="../includes/auth.php" method="POST">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com" required autofocus>
            </div>
            
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
                <button type="button" id="togglePassword">👁️</button>
            </div>
            
            <button type="submit" class="btn-login">🚀 Iniciar Sesión</button>
        </form>
        
        <div class="register-link">
            <p>¿No tienes una cuenta? <a href="../vistas/registro.php">🍟 Regístrate aquí</a></p>
        </div>
        
        <div class="demo-creds">
            <strong>📋 Credenciales de prueba</strong>
            <span>cliente@restaurant.com / cliente123</span><br>
            <span>cajero@restaurant.com / cajero123</span><br>
            <span>cocinero@restaurant.com / cocinero123</span><br>
            <span>admin@restaurant.com / admin123</span>
        </div>
    </div>
</div>
<script src="../assets/js/vista_de_contraseña.js"></script>
    
</body>
</html>