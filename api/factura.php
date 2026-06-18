<?php
require_once '../includes/config.php';

// Validacion de id existentes
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    die("ID de pedido no especificado.");
}

$stmt = $pdo->prepare("
SELECT 
    p.ID_pedido,
    p.Fecha_pedido,
    c.Nombre AS Cliente_Nombre,
    c.Apellido AS Cliente_Apellido,
    pa.Monto,
    pa.Tipo_de_pago,
    dp.Descripcion,
    dp.Cantidad,
    dp.Precio_unitario
FROM pedidos p
INNER JOIN clientes c ON p.ID_cliente = c.ID_cliente
INNER JOIN detallepedidos dp ON p.ID_pedido = dp.ID_pedido 
INNER JOIN pagos pa ON p.ID_pedido = pa.ID_pedido
WHERE p.ID_pedido = ?
");

$stmt->execute([$id]);

// CAMBIO AQUÍ: Usamos fetchAll para obtener TODOS los productos del pedido
$lineas_pedido = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($lineas_pedido)) {
    die("Pedido no encontrado.");
}

// Extraemos los datos generales usando la primera fila obtenida
$datos_generales = $lineas_pedido[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura - Pedido N° <?= $datos_generales['ID_pedido'] ?></title>
    <link rel="stylesheet" href="../assets/css/estilos_factura.css">
</head>
<body>
    <div class="Noimprimir">
        <button onclick="window.print()" style="margin-bottom: 20px; text-align: center;">Imprimir Factura</button>
    </div>
    <div class="ticket-box">
        <div class="header-ticket">
            <h1>SPUDY'S</h1>
            <h2>FACTURA</h2>
        </div>

        <div class="detalles">
            <div class="linea-detalle">
                <span><strong>N° Pedido:</strong></span>
                <span><?= htmlspecialchars($datos_generales['ID_pedido']) ?></span>
            </div>
            
            <div class="linea-detalle">
                <span><strong>Fecha:</strong></span>
                <span><?= htmlspecialchars($datos_generales['Fecha_pedido']) ?></span>
            </div>

            <div class="linea-detalle">
                <span><strong>Cliente:</strong></span>
                <span><?= htmlspecialchars($datos_generales['Cliente_Nombre'] . ' ' . $datos_generales['Cliente_Apellido']) ?></span>
            </div>

            <div class="linea-detalle">
                <span><strong>Método de Pago:</strong></span>
                <span>
                    <?= $datos_generales['Tipo_de_pago'] === 'E' ? '💵 Efectivo' : ($datos_generales['Tipo_de_pago'] === 'Q' ? '📱 QR' : '💳 Tarjeta') ?>
                </span>
            </div>

            <hr>
            <h3>🍔 Productos Comprados</h3>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                <thead>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <th align="left">Producto</th>
                        <th align="center">Cant.</th>
                        <th align="right">Precio</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($lineas_pedido as $linea): 
                    $subtotal = $linea['Cantidad'] * $linea['Precio_unitario'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($linea['Descripcion']) ?></td>
                        <td align="center"><?= $linea['Cantidad'] ?></td>
                        <td align="right">$<?= number_format($linea['Precio_unitario'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <hr>

            <div class="linea-detalle total-section">
                <span><strong>TOTAL PAGADO:</strong></span>
                <span><strong>$<?= number_format($datos_generales['Monto'], 2) ?></strong></span>
            </div>
        </div>

        <div class="footer-ticket">
            <p>¡Gracias por tu compra! 🍔</p>
            <p>Vuelve pronto</p>
        </div>
    </div>

</body>
</html>