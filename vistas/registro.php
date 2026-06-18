<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/estilos_registro.css">
    <title>Spudy's - Registrarse</title>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <h1>🍔 Crear Cuenta</h1>
        <p>Regístrate para hacer tus pedidos</p>
    </div>
    
    <div class="register-body">
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                ⚠️ <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <form action="../includes/registro.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>👤 Nombre</label>
                    <input type="text" name="nombre" placeholder="Tu nombre" required>
                </div>
                <div class="form-group">
                    <label>📝 Apellido</label>
                    <input type="text" name="apellido" placeholder="Tu apellido" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>📧 Correo Electrónico</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com" required>
            </div>
            
            <div class="form-group">
                <label>📱 Teléfono</label>
                <input type="tel" name="telefono" placeholder="Ej: 78912345" pattern="[0-9]{8}" title="8 dígitos">
            </div>
            
            <div class="form-group">
                <label>🔒 Contraseña</label>
                <input type="password" name="password" id="password" placeholder="Mínimo 6 caracteres" required>
                <div class="password-requirements">* Mínimo 6 caracteres</div>
                <button type="button" id="togglePassword">👁️</button>
            </div>
            
            <div class="form-group">
                <label>🔒 Confirmar Contraseña</label>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Repite tu contraseña" required>
                <button type="button" id="toggleConfirmPassword">👁️</button>
            </div>
            
            <button type="submit" class="btn-register">✅ Registrarse</button>
        </form>
        
        <div class="login-link">
            <p>¿Ya tienes una cuenta? <a href="../vistas/login.php">🚀 Iniciar Sesión</a></p>
        </div>
    </div>
</div>

<script src="../assets/js/registro.js"></script>
<script src="../assets/js/vista_de_contraseña.js"></script>
</body>
</html>