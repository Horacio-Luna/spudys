<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
verificarSesion('cocinero');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/estilos_cajero_y_cocinero.css">
    <link rel="stylesheet" href="../assets/css/estilos_cocinero.css">
    <link rel="stylesheet" href="../assets/css/estilos_en_general.css">
    <title>Spudy's - Cocina</title>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-area">
            <div class="logo"><img src="../assets/img/icon.png" alt="logo"></div>
            <h1>Spudy's - Cocina</h1>
        </div>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        </div>
        <a href="#" class="logout-btn" id="cerrar-sesion">Salir</a>
    </div>

    <div class="container">
        <div class="card">
            <h3>📋 Pedidos pendientes</h3>
            <div id="comandas-container" class="comandas-container">
                <div class="sin-pedidos">🔄 Cargando pedidos...</div>
            </div>
        </div>
    </div>

    <audio id="alert-sound" preload="auto">
        <source src="data:audio/wav;base64,U3RlYWx0aCBzb3VuZCBub3QgZGlzcG9uYWJsZQ==" type="audio/wav">
    </audio>

    <script>
    const CONFIG_USUARIO = {
        id: <?= json_encode($_SESSION['usuario']['id']) ?>,
        apiUrl: '../api/registrar_pedido.php'
    };
    </script>
    <script src="../assets/js/cocinero.js"></script>
    <script src="../assets/js/reloj.js"></script>
    <script src="../assets/js/cerrar_sesion.js"></script>
</body>
</html>