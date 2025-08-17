<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT');

require_once 'config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Validar que se recibió el ID
    $id = $_POST['id'] ?? null;
    if (!$id) {
        throw new Exception('ID del vehículo es requerido');
    }

    // Validar campos requeridos
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $precio = $_POST['precio'] ?? '';

    if (empty($marca) || empty($modelo) || empty($color) || empty($precio)) {
        throw new Exception('Todos los campos son requeridos');
    }

    // Validar precio
    if (!is_numeric($precio) || $precio <= 0) {
        throw new Exception('El precio debe ser un número válido mayor a 0');
    }

    // Verificar que el vehículo existe
    $sqlCheck = "SELECT imagen FROM vehiculos WHERE id = ?";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([$id]);
    $vehiculoActual = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$vehiculoActual) {
        throw new Exception('Vehículo no encontrado');
    }

    $imagenActual = $vehiculoActual['imagen'];
    $nuevaImagen = $imagenActual; // Por defecto mantener la imagen actual

    // Procesar nueva imagen SOLO si se subió una nueva
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK && $_FILES['imagen']['size'] > 0) {
        $archivo = $_FILES['imagen'];
        
        // Validar tipo de archivo
        $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($archivo['type'], $tiposPermitidos)) {
            throw new Exception('Tipo de archivo no permitido. Solo JPG, PNG y GIF');
        }

        // Validar tamaño (5MB máximo)
        if ($archivo['size'] > 5 * 1024 * 1024) {
            throw new Exception('El archivo es demasiado grande. Máximo 5MB');
        }

        // Crear directorio uploads si no existe
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // SOLUCIÓN: Eliminar imagen anterior ANTES de crear la nueva
        if ($imagenActual && file_exists($uploadDir . $imagenActual)) {
            unlink($uploadDir . $imagenActual);
        }

        // Generar nombre único SIMPLE (sin timestamp para evitar duplicados)
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreArchivo = 'vehiculo_' . $id . '.' . $extension;
        $rutaDestino = $uploadDir . $nombreArchivo;

        // Si por alguna razón el archivo ya existe, eliminarlo
        if (file_exists($rutaDestino)) {
            unlink($rutaDestino);
        }

        // Mover archivo
        if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            $nuevaImagen = $nombreArchivo;
        } else {
            throw new Exception('Error al subir la imagen');
        }
    }

    // Actualizar vehículo en la base de datos
    $sql = "UPDATE vehiculos SET marca = ?, modelo = ?, color = ?, precio = ?, imagen = ?, fecha_actualizacion = NOW() WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$marca, $modelo, $color, $precio, $nuevaImagen, $id])) {
        echo json_encode([
            'success' => true,
            'message' => 'Vehículo actualizado correctamente',
            'data' => [
                'id' => $id,
                'marca' => $marca,
                'modelo' => $modelo,
                'color' => $color,
                'precio' => $precio,
                'imagen' => $nuevaImagen ? 'http://localhost:81/vehiculos_crud/uploads/' . $nuevaImagen : null
            ]
        ]);
    } else {
        throw new Exception('Error al actualizar el vehículo en la base de datos');
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>