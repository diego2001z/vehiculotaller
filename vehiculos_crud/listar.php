<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

try {
    $sql = "SELECT * FROM vehiculos ORDER BY fecha_creacion DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Procesar imágenes - CORREGIR LA URL
    foreach ($vehiculos as &$vehiculo) {
        if ($vehiculo['imagen']) {
            // Construir la URL completa de la imagen
            $vehiculo['imagen'] = 'http://localhost:81/vehiculos_crud/uploads/' . $vehiculo['imagen'];
        } else {
            $vehiculo['imagen'] = null;
        }
    }
    
    echo json_encode($vehiculos);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>