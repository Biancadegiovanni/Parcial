<?php
session_start();

// Veo si la sesión está activa, sino va al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Conexión con la base de datos
$conexion = new mysqli("localhost", "root", "", "base");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtengo los productos
$resultado = $conexion->query("SELECT * FROM productos"); 
/*if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}*/

?> 



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Listado de Productos</h2>
<a href="logout.php" class="logout-btn">Cerrar sesión</a> <!-- Botón para cerrar sesión -->

<table> <!-- Tabla con los productos -->
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
    </tr>
    <?php while ($fila = $resultado->fetch_assoc()) { ?> <!-- Recorro los productos -->
    <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td>$<?php echo number_format($fila['precio'], 2); ?></td>
    </tr>
    <?php } ?> <!-- Fin del recorrido -->
</table>
</body>
</html>
