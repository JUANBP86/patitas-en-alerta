<?php
require_once __DIR__ . "/../../controllers/UsuarioController.php";
require_once __DIR__ . "/../../models/Usuario.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];
    $ubicacion = $_POST['ubicacion'];

    $usuario = new Usuario($nombre, $email, $password, $rol, $ubicacion);
    $controller = new UsuarioController();
    if ($controller->registrar($usuario)) {
        echo "✅ Usuario registrado con éxito. <a href='login.php'>Iniciar sesión</a>";
        exit;
    } else {
        echo "❌ Error al registrar el usuario.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Registro</title></head>
<body>
<h1>Registro de Usuario</h1>
<form method="post">
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="password" required><br>
    Rol: 
    <select name="rol">
        <option value="ciudadano">Ciudadano</option>
        <option value="fundacion">Fundación</option>
        <option value="admin">Administrador</option>
    </select><br>
    Ubicación: <input type="text" name="ubicacion"><br>
    <button type="submit">Registrar</button>
</form>
</body>
</html>
