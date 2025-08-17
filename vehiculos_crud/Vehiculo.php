<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Conectar a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=ecotec;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Consulta para obtener todos los vehículos
    $sql = "SELECT * FROM vehiculos ORDER BY fecha_creacion DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // Obtener todos los resultados
    $vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Procesar las rutas de imágenes
    foreach ($vehiculos as &$vehiculo) {
        if ($vehiculo['imagen'] && !empty($vehiculo['imagen'])) {
            $vehiculo['imagen'] = 'http://localhost:81/vehiculos_crud/uploads/' . $vehiculo['imagen'];
        } else {
            $vehiculo['imagen'] = null;
        }
    }
    
    // Devolver los vehículos en formato JSON
    echo json_encode($vehiculos);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error al obtener vehículos: ' . $e->getMessage()
    ]);
}
?>