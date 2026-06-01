<?php
// Función para obtener productos del menú
function obtenerProductos($pdo) {
    $stmt = $pdo->query("SELECT ID_platillo, Nombre, Precio, Descripcion, imagen FROM Platillos");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener producto por ID con sus ingredientes
function obtenerProductoConIngredientes($pdo, $id_platillo) {
    $stmt = $pdo->prepare("
        SELECT p.ID_platillo, p.Nombre, p.Precio, p.Descripcion,
               pi.ID_ingrediente, pi.cantidad_necesaria, i.Nombre as ingrediente_nombre, i.Stock
        FROM Platillos p
        LEFT JOIN Producto_Ingredientes pi ON p.ID_platillo = pi.ID_platillo
        LEFT JOIN Ingredientes i ON pi.ID_ingrediente = i.ID_ingrediente
        WHERE p.ID_platillo = ?
    ");
    $stmt->execute([$id_platillo]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para verificar si hay suficiente stock de TODOS los ingredientes
function verificarStockProducto($pdo, $id_platillo, $cantidad) {
    $stmt = $pdo->prepare("
        SELECT i.ID_ingrediente, i.Nombre, i.Stock, COALESCE(pi.cantidad_necesaria, 1) as necesario
        FROM Producto_Ingredientes pi
        JOIN Ingredientes i ON pi.ID_ingrediente = i.ID_ingrediente
        WHERE pi.ID_platillo = ?
    ");
    $stmt->execute([$id_platillo]);
    $ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($ingredientes as $ing) {
        $stockNecesario = $ing['necesario'] * $cantidad;
        if ($ing['Stock'] < $stockNecesario) {
            return [
                'disponible' => false,
                'faltante' => $ing['Nombre'],
                'stock_actual' => $ing['Stock'],
                'necesario' => $stockNecesario
            ];
        }
    }
    return ['disponible' => true];
}

// Función para descontar stock de TODOS los ingredientes de un producto
function descontarStockProducto($pdo, $id_platillo, $cantidad) {
    $stmt = $pdo->prepare("
        SELECT ID_ingrediente, cantidad_necesaria 
        FROM Producto_Ingredientes 
        WHERE ID_platillo = ?
    ");
    $stmt->execute([$id_platillo]);
    $ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($ingredientes as $ing) {
        $stockRestar = $ing['cantidad_necesaria'] * $cantidad;
        $stmtUpdate = $pdo->prepare("
            UPDATE Ingredientes 
            SET Stock = Stock - ? 
            WHERE ID_ingrediente = ? AND Stock >= ?
        ");
        $stmtUpdate->execute([$stockRestar, $ing['ID_ingrediente'], $stockRestar]);
        if ($stmtUpdate->rowCount() == 0) {
            return false;
        }
    }
    return true;
}

// Función para obtener todos los ingredientes
function obtenerIngredientes($pdo) {
    $stmt = $pdo->query("SELECT ID_ingrediente, Nombre, Stock FROM Ingredientes ORDER BY Nombre");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener ingredientes de un producto específico
function obtenerIngredientesDeProducto($pdo, $id_platillo) {
    $stmt = $pdo->prepare("
        SELECT pi.ID_ingrediente, i.Nombre, pi.cantidad_necesaria, i.Stock
        FROM Producto_Ingredientes pi
        JOIN Ingredientes i ON pi.ID_ingrediente = i.ID_ingrediente
        WHERE pi.ID_platillo = ?
    ");
    $stmt->execute([$id_platillo]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para actualizar los ingredientes de un producto
function actualizarIngredientesProducto($pdo, $id_platillo, $ingredientes) {
    // Primero eliminar asociaciones existentes
    $stmtDel = $pdo->prepare("DELETE FROM Producto_Ingredientes WHERE ID_platillo = ?");
    $stmtDel->execute([$id_platillo]);
    
    // Insertar nuevas asociaciones
    $stmtIns = $pdo->prepare("INSERT INTO Producto_Ingredientes (ID_platillo, ID_ingrediente, cantidad_necesaria) VALUES (?, ?, ?)");
    foreach ($ingredientes as $ing) {
        $stmtIns->execute([$id_platillo, $ing['id_ingrediente'], $ing['cantidad']]);
    }
    return true;
}

// Resto de funciones existentes...
function actualizarStock($pdo, $id_ingrediente, $cantidad_restar) {
    $stmt = $pdo->prepare("UPDATE Ingredientes SET Stock = Stock - ? WHERE ID_ingrediente = ? AND Stock >= ?");
    $stmt->execute([$cantidad_restar, $id_ingrediente, $cantidad_restar]);
    return $stmt->rowCount() > 0;
}

function verificarStockBajo($pdo, $limite = 10) {
    $stmt = $pdo->prepare("SELECT ID_ingrediente, Nombre, Stock FROM Ingredientes WHERE Stock < ?");
    $stmt->execute([$limite]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerClientes($pdo) {
    $stmt = $pdo->query("SELECT ID_cliente, Nombre, Apellido, Correo, Telefono FROM Clientes");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>