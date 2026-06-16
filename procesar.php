<?php
// 1. Inicialización obligatoria de la sesión
session_start();

// 2. Captura de datos mediante la superglobal $_POST
$nombre = $_POST['nombre'] ?? '';
$departamento = $_POST['departamento'] ?? '';
$categoria = $_POST['categoria'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';

// 3. Validación estricta: Verificar que la descripción no esté vacía
if (empty(trim($descripcion))) {
    die("Error: Debes describir el problema.");
}

// 4. Lógica de Negocio: Generar número aleatorio y guardar en arreglo asociativo
$num_ticket = rand(1000, 9999);

$_SESSION['ticket_actual'] = [
    'ticket' => $num_ticket,
    'nombre' => $nombre,
    'departamento' => $departamento,
    'categoria' => $categoria
];

// 5. Redirección y finalización del script
header("Location: comprobante.php");
exit;
?>