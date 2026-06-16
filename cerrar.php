<?php
session_start();
// Destruye todas las variables de sesión activas
session_destroy();

// Redirige al index para simular el cierre
header("Location: index.php");
exit;
?>