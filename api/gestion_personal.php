<?php
error_reporting(0);
header('Content-Type: application/json');
require_once '../includes/config.php';

$accion = $_GET['accion'] ?? '';
$data = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    // Crear tabla de detalles si no existe
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Personal_Detalles (
            ID_personal_detalle INT AUTO_INCREMENT PRIMARY KEY,
            ID_empleado INT NOT NULL,
            Rol_empleado VARCHAR(20) NOT NULL,
            Sueldo DECIMAL(10,2) DEFAULT 0,
            Horario_entrada TIME DEFAULT '09:00:00',
            Horario_salida TIME DEFAULT '21:00:00',
            Fecha_contrato DATE DEFAULT (CURRENT_DATE),
            UNIQUE KEY unique_empleado (ID_empleado, Rol_empleado)
        )
    ");
    
    switch ($accion) {
        case 'listar':
            $personal = [];
            
            // Obtener administradores
            $admins = $pdo->query("SELECT ID_administrador as id, 'admin' as rol, Nombre, Apellido, Correo, Telefono, Contrasenia FROM Administradores")->fetchAll();
            foreach ($admins as $a) {
                $det = $pdo->prepare("SELECT Sueldo, Horario_entrada, Horario_salida, Fecha_contrato FROM Personal_Detalles WHERE ID_empleado = ? AND Rol_empleado = 'admin'");
                $det->execute([$a['id']]);
                $d = $det->fetch(PDO::FETCH_ASSOC);
                $personal[] = [
                    'id' => $a['id'],
                    'rol' => 'admin',
                    'Nombre' => $a['Nombre'],
                    'Apellido' => $a['Apellido'],
                    'Correo' => $a['Correo'],
                    'Telefono' => $a['Telefono'],
                    'Contrasenia' => $a['Contrasenia'],
                    'nombre_completo' => $a['Nombre'] . ' ' . $a['Apellido'],
                    'sueldo' => $d['Sueldo'] ?? 0,
                    'horario_entrada' => $d['Horario_entrada'] ?? '09:00',
                    'horario_salida' => $d['Horario_salida'] ?? '21:00',
                    'fecha_contrato' => $d['Fecha_contrato'] ?? date('Y-m-d')
                ];
            }
            
            // Obtener cajeros
            $cajeros = $pdo->query("SELECT ID_cajero as id, 'cajero' as rol, Nombre, Apellido, Correo, Telefono, Contrasenia FROM Cajeros")->fetchAll();
            foreach ($cajeros as $c) {
                $det = $pdo->prepare("SELECT Sueldo, Horario_entrada, Horario_salida, Fecha_contrato FROM Personal_Detalles WHERE ID_empleado = ? AND Rol_empleado = 'cajero'");
                $det->execute([$c['id']]);
                $d = $det->fetch(PDO::FETCH_ASSOC);
                $personal[] = [
                    'id' => $c['id'],
                    'rol' => 'cajero',
                    'Nombre' => $c['Nombre'],
                    'Apellido' => $c['Apellido'],
                    'Correo' => $c['Correo'],
                    'Telefono' => $c['Telefono'],
                    'Contrasenia' => $c['Contrasenia'],
                    'nombre_completo' => $c['Nombre'] . ' ' . $c['Apellido'],
                    'sueldo' => $d['Sueldo'] ?? 0,
                    'horario_entrada' => $d['Horario_entrada'] ?? '10:00',
                    'horario_salida' => $d['Horario_salida'] ?? '20:00',
                    'fecha_contrato' => $d['Fecha_contrato'] ?? date('Y-m-d')
                ];
            }
            
            // Obtener cocineros
            $cocineros = $pdo->query("SELECT ID_cocinero as id, 'cocinero' as rol, Nombre, Apellido, Correo, Telefono, NIT, Contrasenia FROM Cocineros")->fetchAll();
            foreach ($cocineros as $co) {
                $det = $pdo->prepare("SELECT Sueldo, Horario_entrada, Horario_salida, Fecha_contrato FROM Personal_Detalles WHERE ID_empleado = ? AND Rol_empleado = 'cocinero'");
                $det->execute([$co['id']]);
                $d = $det->fetch(PDO::FETCH_ASSOC);
                $personal[] = [
                    'id' => $co['id'],
                    'rol' => 'cocinero',
                    'Nombre' => $co['Nombre'],
                    'Apellido' => $co['Apellido'],
                    'Correo' => $co['Correo'],
                    'Telefono' => $co['Telefono'],
                    'Contrasenia' => $co['Contrasenia'],
                    'nombre_completo' => $co['Nombre'] . ' ' . $co['Apellido'],
                    'sueldo' => $d['Sueldo'] ?? 0,
                    'horario_entrada' => $d['Horario_entrada'] ?? '12:00',
                    'horario_salida' => $d['Horario_salida'] ?? '22:00',
                    'fecha_contrato' => $d['Fecha_contrato'] ?? date('Y-m-d')
                ];
            }
            
            echo json_encode($personal, JSON_UNESCAPED_UNICODE);
            break;
            
        case 'agregar':
            $tabla = $data['rol'] === 'admin' ? 'Administradores' : ($data['rol'] === 'cajero' ? 'Cajeros' : 'Cocineros');
            $cargo = $data['rol'] === 'admin' ? 1 : ($data['rol'] === 'cajero' ? 2 : 3);
            
            $stmt = $pdo->prepare("INSERT INTO $tabla (ID_cargo, Nombre, Apellido, Correo, Telefono, Contrasenia) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$cargo, $data['nombre'], $data['apellido'], $data['correo'] ?? '', $data['telefono'] ?? '', $data['contrasenia'] ?? '123456']);
            $id = $pdo->lastInsertId();
            
            $stmt2 = $pdo->prepare("INSERT INTO Personal_Detalles (ID_empleado, Rol_empleado, Sueldo, Horario_entrada, Horario_salida) VALUES (?, ?, ?, ?, ?)");
            $stmt2->execute([$id, $data['rol'], $data['sueldo'] ?? 0, $data['horario_entrada'] ?? '09:00', $data['horario_salida'] ?? '21:00']);
            
            echo json_encode(['exito' => true, 'mensaje' => 'Empleado agregado', 'id' => $id]);
            break;
            
        case 'actualizar':
            $stmt = $pdo->prepare("INSERT INTO Personal_Detalles (ID_empleado, Rol_empleado, Sueldo, Horario_entrada, Horario_salida) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE Sueldo = VALUES(Sueldo), Horario_entrada = VALUES(Horario_entrada), Horario_salida = VALUES(Horario_salida)");
            $stmt->execute([$data['id'], $data['rol'], $data['sueldo'], $data['horario_entrada'], $data['horario_salida']]);
            echo json_encode(['exito' => true]);
            break;
            
        case 'actualizar_completo':
            $tabla = $data['rol'] === 'admin' ? 'Administradores' : ($data['rol'] === 'cajero' ? 'Cajeros' : 'Cocineros');
            $id_col = $data['rol'] === 'admin' ? 'ID_administrador' : ($data['rol'] === 'cajero' ? 'ID_cajero' : 'ID_cocinero');
            
            // Actualizar datos básicos incluyendo contraseña
            $sql = "UPDATE $tabla SET Nombre = ?, Apellido = ?, Correo = ?, Telefono = ?";
            $params = [$data['nombre'], $data['apellido'], $data['correo'], $data['telefono']];
            
            // Si se proporcionó una nueva contraseña, actualizarla
            if (!empty($data['contrasenia']) && $data['contrasenia'] !== '********') {
                $sql .= ", Contrasenia = ?";
                $params[] = $data['contrasenia'];
            }
            
            $sql .= " WHERE $id_col = ?";
            $params[] = $data['id'];
            
            $pdo->prepare($sql)->execute($params);
            
            // Actualizar detalles de personal
            $pdo->prepare("INSERT INTO Personal_Detalles (ID_empleado, Rol_empleado, Sueldo, Horario_entrada, Horario_salida) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE Sueldo = VALUES(Sueldo), Horario_entrada = VALUES(Horario_entrada), Horario_salida = VALUES(Horario_salida)")->execute([$data['id'], $data['nuevo_rol'], $data['sueldo'], $data['horario_entrada'], $data['horario_salida']]);
            
            echo json_encode(['exito' => true, 'mensaje' => 'Empleado actualizado']);
            break;
            
        case 'eliminar':
            $pdo->prepare("DELETE FROM Personal_Detalles WHERE ID_empleado = ? AND Rol_empleado = ?")->execute([$data['id'], $data['rol']]);
            $tabla = $data['rol'] === 'admin' ? 'Administradores' : ($data['rol'] === 'cajero' ? 'Cajeros' : 'Cocineros');
            $id_col = $data['rol'] === 'admin' ? 'ID_administrador' : ($data['rol'] === 'cajero' ? 'ID_cajero' : 'ID_cocinero');
            $pdo->prepare("DELETE FROM $tabla WHERE $id_col = ?")->execute([$data['id']]);
            echo json_encode(['exito' => true, 'mensaje' => 'Empleado despedido']);
            break;
            
        default:
            echo json_encode(['error' => 'Acción no válida: ' . $accion]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>