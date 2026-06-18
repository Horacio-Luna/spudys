<?php
require_once '../includes/config.php';

$stmt = $pdo->query("
    SELECT *
    FROM cierres_caja
    ORDER BY Fecha DESC
");

echo json_encode(
    $stmt->fetchAll(PDO::FETCH_ASSOC)
);