<?php
require_once '../includes/config.php';
$id = $_GET['id'];
//Dato del cierre de caja
$stmt = $pdo->prepare("
    SELECT *
    FROM cierres_caja
    WHERE ID_cierre = ?
");


$stmt->execute([$id]);

$cierre = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja N° <?= $cierre['ID_cierre'] ?></title>
    
    <style>
        /* --- ESTILOS PARA PANTALLA --- */
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #eaeded;
            margin: 0;
            padding: 30px;
            display: flex;
            justify-content: center;
        }

        .cierre-box {
            background: #ffffff;
            width: 320px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            border: 1px solid #dcdde1;
        }

        .header-reporte {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header-reporte h1 {
            margin: 0;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .header-reporte h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #2f3640;
        }

        .meta-info {
            font-size: 13px;
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .meta-info p {
            margin: 4px 0;
        }

        .tabla-desglose {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tabla-desglose td {
            padding: 6px 0;
            font-size: 14px;
        }

        .tabla-desglose td.monto {
            text-align: right;
        }

        .total-row {
            border-top: 2px dashed #000;
            border-bottom: 2px dashed #000;
            font-weight: bold;
            font-size: 16px;
        }
        
        .total-row td {
            padding: 10px 0 !important;
        }

        .firma-area {
            text-align: center;
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
            font-size: 12px;
        }

        /* --- OPTIMIZACIÓN DE IMPRESIÓN --- */
        @media print {
            body {
                background-color: #fff;
                padding: 0;
                display: block;
            }
            .cierre-box {
                width: 100%;
                box-shadow: none;
                border: none;
                padding: 0;
            }
            @page {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="cierre-box">
        <div class="header-reporte">
            <h1>SPUDY'S</h1>
            <h2>ARQUEO / CIERRE DE CAJA</h2>
        </div>

        <div class="meta-info">
            <p><strong>N° Cierre:</strong> #<?= htmlspecialchars($cierre['ID_cierre']) ?></p>
            <p><strong>Fecha/Hora:</strong> <?= htmlspecialchars($cierre['Hora_cierre']) ?></p>

        <table class="tabla-desglose">
            <thead>
                </thead>
            <tbody>
                <tr>
                    <td>📦 Cant. Pedidos:</td>
                    <td class="monto"><?= htmlspecialchars($cierre['Cantidad_pedidos']) ?> u.</td>
                </tr>
                <tr>
                    <td>💵 Efectivo:</td>
                    <td class="monto">Bs <?= number_format($cierre['Efectivo'] ?? 0, 2) ?></td>
                </tr>
                <tr>
                    <td>💳 Tarjeta:</td>
                    <td class="monto">Bs <?= number_format($cierre['Tarjeta'] ?? 0, 2) ?></td>
                </tr>
                <tr>
                    <td>📱 Transferencia QR:</td>
                    <td class="monto">Bs <?= number_format($cierre['QR'] ?? 0, 2) ?></td>
                </tr>
                
                <tr class="total-row">
                    <td>TOTAL VENTAS:</td>
                    <td class="monto">Bs <?= number_format($cierre['Total_ventas'] ?? 0, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="firma-area">
            <br><br>
            <p>-----------------------------------</p>
            <p>Firma del Cajero / Auditor</p>
        </div>
    </div>

</body>
</html>