<?php
// Procesador de guardado para tabla3.html
// Ruta esperada: model/componentes/tablas/tabla3/conexion.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tabla3.html');
    exit;
}

$nombre    = trim((string) ($_POST['nombre'] ?? ''));
$apellido  = trim((string) ($_POST['apellido'] ?? ''));
$telefono  = trim((string) ($_POST['telefono'] ?? ''));
$correo    = trim((string) ($_POST['correo'] ?? ''));
$direccion = trim((string) ($_POST['direccion'] ?? ''));

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'bdtabla';

$tituloModal  = 'Registro completado';
$mensajeModal = 'Usuario Registrado';
$urlRetorno   = 'tabla3.html';

try {
    $conexion = new mysqli($host, $user, $pass, $db);
    $conexion->set_charset('utf8mb4');

    $sqlTabla = "CREATE TABLE IF NOT EXISTS `registro` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nombre` VARCHAR(120) NOT NULL,
        `apellido` VARCHAR(120) NOT NULL,
        `telefono` VARCHAR(50) NOT NULL,
        `correo` VARCHAR(150) NOT NULL,
        `direccion` VARCHAR(255) NOT NULL,
        `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conexion->query($sqlTabla);

    $stmt = $conexion->prepare(
        "INSERT INTO `registro` (`nombre`, `apellido`, `telefono`, `correo`, `direccion`) VALUES (?, ?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param('sssss', $nombre, $apellido, $telefono, $correo, $direccion);
        $stmt->execute();
        $stmt->close();
    }

    $conexion->close();
} catch (Throwable $e) {
    // Si aún no está creada la BD/tabla en el entorno local, permite comprobar el modal sin error fatal
    $tituloModal  = 'Aviso del entorno';
    $mensajeModal = 'No se pudo guardar en la base de datos (' . $e->getMessage() . ').';
}

if (is_file(__DIR__ . '/modal_registro.php')) {
    include __DIR__ . '/modal_registro.php';
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($tituloModal, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            background: #F4F6F8;
            color: #0F1115;
        }
        .caja {
            background: #FFFFFF;
            padding: 2rem;
            border-radius: 18px;
            max-width: 430px;
            text-align: center;
            box-shadow: 0 20px 45px rgba(15, 17, 21, 0.16);
            border-top: 5px solid #189AB4;
        }
        a {
            display: inline-block;
            margin-top: 1.25rem;
            padding: 0.65rem 2rem;
            border-radius: 999px;
            background: #189AB4;
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h2><?php echo htmlspecialchars($tituloModal, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p><?php echo htmlspecialchars($mensajeModal, ENT_QUOTES, 'UTF-8'); ?></p>
        <a href="<?php echo htmlspecialchars($urlRetorno, ENT_QUOTES, 'UTF-8'); ?>">Aceptar</a>
    </div>
</body>
</html>