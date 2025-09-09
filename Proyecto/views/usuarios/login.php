<?php
// Mostrar errores solo durante desarrollo (quita o comenta en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Buscar el controlador en rutas comunes relativas a esta vista
$controllerPaths = [
    __DIR__ . '/../../controllers/UsuarioController.php',
    __DIR__ . '/../../../controllers/UsuarioController.php',
    __DIR__ . '/../controllers/UsuarioController.php'
];

$controllerFound = false;
foreach ($controllerPaths as $p) {
    if (file_exists($p)) {
        require_once $p;
        $controllerFound = true;
        break;
    }
}

$mensaje = "";

if (!$controllerFound) {
    $mensaje = "Error: no se encontró UsuarioController.php. Verifica la estructura de carpetas.";
}

// Procesar POST (login)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $controllerFound) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $mensaje = "Completa el email y la contraseña.";
    } else {
        try {
            $controller = new UsuarioController();
            $usuario = $controller->login($email, $password);

            if ($usuario) {
                // Guardar datos esenciales en sesión (array asociativo)
                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'email' => $usuario['email'],
                    'rol' => $usuario['rol'],
                    'ubicacion' => $usuario['ubicacion']
                ];

                // Decide la ruta de redirección (usa /public/index.php si existe)
                $redirectCandidates = [
                    '/public/index.php',
                    '/index.php',
                    '../../public/index.php',
                    '../../index.php'
                ];
                $redirect = null;
                foreach ($redirectCandidates as $r) {
                    // Verificar existencia del archivo en el document root (si es posible)
                    $abs = $_SERVER['DOCUMENT_ROOT'] . $r;
                    if (@file_exists($abs)) {
                        $redirect = $r;
                        break;
                    }
                }
                // Si no detectamos, usar la primera opción relativa
                if ($redirect === null) $redirect = '/public/index.php';

                header("Location: " . $redirect);
                exit;
            } else {
                $mensaje = "❌ Credenciales incorrectas.";
            }
        } catch (Exception $e) {
            $mensaje = "Error en el proceso de login: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login | Patitas en Alerta</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="ht
