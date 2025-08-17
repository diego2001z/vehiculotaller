<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configuración de la base de datos
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

try {
    // Validar datos requeridos
    if (empty($_POST['marca']) || empty($_POST['modelo']) || empty($_POST['color']) || empty($_POST['precio'])) {
        throw new Exception('Todos los campos son requeridos');
    }

    // Conectar a la base de datos
    $pdo = conectarDB();
    
    // Procesar imagen si se subió
    $imagenPath = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        
        // Crear directorio si no existe
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generar nombre único para la imagen
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $extension;
        $imagenPath = $uploadDir . $fileName;
        
        // Validar tipo de archivo
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($extension), $allowedTypes)) {
            throw new Exception('Tipo de archivo no permitido. Solo se permiten: jpg, jpeg, png, gif');
        }
        
        // Mover archivo subido
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $imagenPath)) {
            throw new Exception('Error al subir la imagen');
        }
    }
    
    // Insertar vehículo en la base de datos
    $sql = "INSERT INTO vehiculos (marca, modelo, color, precio, imagen, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['marca'],
        $_POST['modelo'], 
        $_POST['color'],
        $_POST['precio'],
        $imagenPath ? basename($imagenPath) : null
    ]);
    
    // Obtener el ID del vehículo insertado
    $vehiculoId = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'Vehículo agregado exitosamente',
        'id' => $vehiculoId
    ]);
    
} catch (Exception $e) {
    // Si hubo error y se subió una imagen, eliminarla
    if (isset($imagenPath) && file_exists($imagenPath)) {
        unlink($imagenPath);
    }
    
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    // Si hubo error y se subió una imagen, eliminarla
    if (isset($imagenPath) && file_exists($imagenPath)) {
        unlink($imagenPath);
    }
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error de base de datos: ' . $e->getMessage()
    ]);
}
?>