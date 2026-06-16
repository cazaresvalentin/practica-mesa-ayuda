<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesa de Ayuda - Reporte de Fallas</title>
</head>
<body>
    <h2>Portal Interno de TI: Reportar Falla</h2>
    <form action="procesar.php" method="POST">
        
        <label for="nombre">Nombre del Empleado:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="departamento">Departamento:</label><br>
        <select id="departamento" name="departamento">
            <option value="Desarrollo">Desarrollo</option>
            <option value="Marketing">Marketing</option>
            <option value="Recursos Humanos">Recursos Humanos</option>
            <option value="Dirección">Dirección</option>
        </select><br><br>

        <label for="categoria">Categoría del Problema:</label><br>
        <select id="categoria" name="categoria">
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Redes">Redes</option>
        </select><br><br>

        <label for="descripcion">Descripción de la falla:</label><br>
        <textarea id="descripcion" name="descripcion" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Generar Ticket</button>
    </form>
</body>
</html>