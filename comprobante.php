<?php
// 1. Iniciar la sesión
session_start();

// 2. Validación de seguridad: Redirigir si no existe el ticket en la sesión
if (!isset($_SESSION['ticket_actual'])) {
    header("Location: index.php");
    exit;
}

// Extraer los datos de la sesión para facilitar la lectura
$ticket = $_SESSION['ticket_actual'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Ticket</title>
</head>
<body>
    <h2>¡Reporte Exitoso!</h2>
    
    <!-- 3. Renderizado del mensaje de éxito solicitado -->
    <p>
        Se ha generado el Ticket #<strong><?php echo $ticket['ticket']; ?></strong>. 
        El equipo de soporte atenderá la falla de <strong><?php echo $ticket['categoria']; ?></strong> 
        reportada por <strong><?php echo $ticket['nombre']; ?></strong> del departamento de 
        <strong><?php echo $ticket['departamento']; ?></strong>.
    </p>

    <!-- 4. Destrucción del estado (Botón de salida) -->
    <br>
    <a href="cerrar.php"><button>Registrar otro ticket / Cerrar</button></a>
</body>
</html>