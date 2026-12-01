
<?php
require_once __DIR__ . '/config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Método no permitido');
}

try {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $servicio = trim($_POST['servicio'] ?? '');
    $fecha = trim($_POST['fecha_preferida'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        exit('Verifica el nombre y el correo electrónico.');
    }

    // Convertir fecha al formato MySQL
    $fechaSQL = null;

    if ($fecha !== '') {
        $fechaSQL = str_replace('T', ' ', $fecha) . ':00';

        $fechaValidada = DateTime::createFromFormat(
            'Y-m-d H:i:s',
            $fechaSQL
        );

        if (!$fechaValidada || $fechaValidada->format('Y-m-d H:i:s') !== $fechaSQL) {
            exit('La fecha seleccionada no es válida.');
        }
    }

    // El servicio se conserva en el mensaje mientras
    // verificamos la estructura de la tabla servicios.
    $mensajeCompleto = "Servicio solicitado: " . $servicio .
                       "\n" . $mensaje;

    $sql = "INSERT INTO citas
            (nombre, correo, telefono, fecha_preferida, mensaje)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        $nombre,
        $correo,
        $telefono ?: null,
        $fechaSQL,
        $mensajeCompleto
    ]);

    echo "¡Tu solicitud de cita se guardó correctamente!";

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "No se pudo guardar la cita.";
}
