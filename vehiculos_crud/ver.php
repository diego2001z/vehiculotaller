<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

try {
    // Obtener datos JSON del cuerpo de la petición
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validar que se envió el ID
    if (empty($input['id'])) {
        throw new Exception('ID del vehículo es requerido');
    }
    
    // La variable $pdo ya está disponible desde config.php
    
    // Obtener información del vehículo antes de eliminarlo (para eliminar imagen)
    $sqlSelect = "SELECT imagen FROM vehiculos WHERE id = ?";
    $stmtSelect = $pdo->prepare($sqlSelect);
    $stmtSelect->execute([$input['id']]);
    $vehiculo = $stmtSelect->fetch(PDO::FETCH_ASSOC);
    
    if (!$vehiculo) {
        throw new Exception('Vehículo no encontrado');
    }
    
    // Eliminar vehículo de la base de datos
    $sql = "DELETE FROM vehiculos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$input['id']]);
    
    if ($stmt->rowCount() === 0) {
        throw new Exception('No se pudo eliminar el vehículo');
    }
    
    // Eliminar imagen del servidor si existe
    if ($vehiculo['imagen'] && file_exists('uploads/' . $vehiculo['imagen'])) {
        unlink('uploads/' . $vehiculo['imagen']);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehículo eliminado exitosamente'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error de base de datos: ' . $e->getMessage()
    ]);
}
?>