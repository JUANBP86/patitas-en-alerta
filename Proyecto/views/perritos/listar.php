<?php
require_once __DIR__ . "/../../controllers/PerritoController.php";
$controller = new PerritoController();
$perritos = $controller->listar();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Perritos</title>
</head>
<body>
    <h1>Lista de Perritos</h1>
    <a href="registrar.php">➕ Registrar Perrito</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Ubicación</th>
            <th>Estado</th>
        </tr>
        <?php while($row = $perritos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td><?php echo $row['ubicacion']; ?></td>
                <td><?php echo $row['estado']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
