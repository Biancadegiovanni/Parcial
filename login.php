<?php
session_start();

// Conexión con la base de datos
$conexion = mysqli_connect ("localhost", "root", "", "base");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Veo si hay una sesion activa para redirigir
if (isset($_SESSION['usuario_id'])) {
    header("Location: productos.php");
    exit();
}

// Inicializo las variables
$username = isset($_COOKIE['ultimo_usuario']) ? $_COOKIE['ultimo_usuario'] : "";
$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $consulta = "SELECT id, password FROM usuarios WHERE username = '$username'";
    $resultado = $conexion->query($consulta); // Hago la consulta correspondiente

    if ($resultado && $resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if ($password == $usuario['password']) {
            $_SESSION['usuario_id'] = $usuario['id'];
            setcookie("ultimo_usuario", $username, time() + (7 * 24 * 60 * 60), "/"); // Guardo en cookie el último usuario por 7 dias
            header("Location: productos.php"); // Redirijo a productos
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset = "UTF-8">
    <title> Login </title>
    <link rel = "stylesheet" href = "styles.css">
</head>
<body>
    <div class = "login-container">
    <h2> Iniciar Sesión </h2>
    <form method = "post"> <!-- Formulario con campos username y password -->
        <label> Usuario: </label><br>
        <input type = "text" name = "username" value = "<?php echo htmlspecialchars($username); ?>" required><br>
        <label> Contraseña: </label>
        <br>
        <input type = "password" name = "password" required> <!-- no deberia usar required por seguridad -->
        <br>
        <button type = "submit"> Ingresar </button>
    </form>
    <?php if ($error) echo "p class = 'error'> $error </p>"; 
    ?>
    </div>
</body>
</html>




