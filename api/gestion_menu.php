<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

$accion = $_GET['accion'] ?? '';
$data = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    switch ($accion) {
        case 'listar':
            $stmt = $pdo->query("SELECT ID_platillo, Nombre, Precio, Descripcion, imagen FROM Platillos ORDER BY Nombre");
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($productos as &$p) {
                // Si no hay imagen, asignar default
                if (empty($p['imagen'])) $p['imagen'] = 'default.png';
                
                $stmt2 = $pdo->prepare("SELECT i.ID_ingrediente, i.Nombre as ingrediente_nombre, pi.cantidad_necesaria FROM Producto_Ingredientes pi JOIN Ingredientes i ON pi.ID_ingrediente = i.ID_ingrediente WHERE pi.ID_platillo = ?");
                $stmt2->execute([$p['ID_platillo']]);
                $p['ingredientes'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
            }
            echo json_encode($productos, JSON_UNESCAPED_UNICODE);
            break;
            
        case 'agregar':
            
            $imagen = $data['imagen'] ?? 'default.png';
            $stmt = $pdo->prepare("INSERT INTO Platillos (Nombre, Precio, Descripcion, ID_administrador, imagen) VALUES (?, ?, ?, 1, ?)");
            $stmt->execute([$data['nombre'], $data['precio'], $data['descripcion'], $imagen]);
            echo json_encode(['exito' => true, 'id_platillo' => $pdo->lastInsertId()]);
            break;
            
        case 'actualizar':
            // Obtener imagen actual
            $stmtImg = $pdo->prepare(
                    "SELECT imagen FROM Platillos WHERE ID_platillo = ?"
            );
            $stmtImg->execute([$data['id_platillo']]);
            $imagenActual = $stmtImg->fetchColumn();

            $imagen = !empty($data['imagen'])
                ? $data['imagen']
                : $imagenActual;
            $stmt = $pdo->prepare("UPDATE Platillos SET Nombre = ?, Precio = ?, Descripcion = ?, imagen = ? WHERE ID_platillo = ?");
            $stmt->execute([$data['nombre'], $data['precio'], $data['descripcion'], $imagen, $data['id_platillo']]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'eliminar':
            $stmt = $pdo->prepare("SELECT imagen FROM Platillos WHERE ID_platillo = ?");
            $stmt->execute([$data['id_platillo']]);
            $img = $stmt->fetchColumn();
            if ($img && $img != 'default.png') {
                $ruta = $_SERVER['DOCUMENT_ROOT'] . '../assets/img/productos/' . $img;
                if (file_exists($ruta)) unlink($ruta);
            }
            $pdo->prepare("DELETE FROM Producto_Ingredientes WHERE ID_platillo = ?")->execute([$data['id_platillo']]);
            $pdo->prepare("DELETE FROM Platillos WHERE ID_platillo = ?")->execute([$data['id_platillo']]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'obtener':
            $stmt = $pdo->prepare("SELECT p.ID_platillo, p.Nombre, p.Precio, p.Descripcion, p.imagen, pi.ID_ingrediente, pi.cantidad_necesaria, i.Nombre as ingrediente_nombre FROM Platillos p LEFT JOIN Producto_Ingredientes pi ON p.ID_platillo = pi.ID_platillo LEFT JOIN Ingredientes i ON pi.ID_ingrediente = i.ID_ingrediente WHERE p.ID_platillo = ?");
            $stmt->execute([$_GET['id']]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
            break;
            
        case 'actualizar_ingredientes':
            $pdo->prepare("DELETE FROM Producto_Ingredientes WHERE ID_platillo = ?")->execute([$data['id_platillo']]);
            foreach ($data['ingredientes'] as $ing) {
                $pdo->prepare("INSERT INTO Producto_Ingredientes (ID_platillo, ID_ingrediente, cantidad_necesaria) VALUES (?, ?, ?)")->execute([$data['id_platillo'], $ing['id_ingrediente'], $ing['cantidad']]);
            }
            echo json_encode(['exito' => true]);
            break;
            
        default:
            echo json_encode(['error' => 'Acción no válida: ' . $accion]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>