<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST, GET');

require_once 'config.php';

try {
    // Obtener ID del vehículo a eliminar
    $id = $_GET['id'] ?? $_POST['id'] ?? null;
    
    if (!$id) {
        throw new Exception('ID del vehículo no proporcionado');
    }
    
    // Primero verificar si el vehículo existe y obtener la imagen
    $sqlCheck = "SELECT imagen FROM vehiculos WHERE id = ?";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([$id]);
    $vehiculo = $stmtCheck->fetch(PDO::FETCH_ASSOC);
    
    if (!$vehiculo) {
        throw new Exception('Vehículo no encontrado');
    }
    
    // Eliminar imagen si existe
    if ($vehiculo['imagen']) {
        $imagePath = 'uploads/' . basename($vehiculo['imagen']);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    // Eliminar vehículo de la base de datos
    $sql = "DELETE FROM vehiculos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        echo json_encode([
            'success' => true, 
            'message' => 'Vehículo eliminado correctamente'
        ]);
    } else {
        throw new Exception('Error al eliminar el vehículo de la base de datos');
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>