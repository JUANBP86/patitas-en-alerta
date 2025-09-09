<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Patitas en Alerta</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🐾 Patitas en Alerta</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['usuario'])): ?>
          <li class="nav-item">
            <span class="nav-link">Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></strong> 👋</span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/views/usuarios/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="/views/usuarios/login.php"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/views/usuarios/register.php"><i class="fas fa-user-plus"></i> Registrarse</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <?php if (isset($_SESSION['usuario'])): ?>
    <div class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse border-end" id="sidebarMenu">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link" href="/views/perritos/listar.php"><i class="fas fa-dog"></i> Ver Perritos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/views/perritos/registrar.php"><i class="fas fa-plus-circle"></i> Registrar Perrito</a>
          </li>
        </ul>
      </div>
    </div>
    <?php endif; ?>

    <!-- Contenido principal -->
    <main class="<?php echo isset($_SESSION['usuario']) ? 'col-md-9 ms-sm-auto col-lg-10 px-md-4' : 'col-12'; ?>">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Panel Principal</h1>
      </div>

      <?php if (isset($_SESSION['usuario'])): ?>
        <div class="alert alert-success">
          Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?> 👋.
          Usa el menú lateral para gestionar los reportes de perritos.
        </div>
      <?php else: ?>
        <div class="alert alert-info">
          Para acceder al sistema debes iniciar sesión o registrarte.
        </div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-6">
          <div class="card shadow-sm mb-4">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-dog text-primary"></i> Reporta un Perrito</h5>
              <p class="card-text">Ayuda a rescatar perritos en situación de calle. Regístralos para que una fundación cercana pueda atenderlos.</p>
              <?php if (isset($_SESSION['usuario'])): ?>
                <a href="/views/usuarios/login.php" class="btn btn-primary">Registrar Perrito</a>
              <?php else: ?>
                <a href="/views/usuarios/login.php" class="btn btn-secondary">Inicia sesión para continuar</a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm mb-4">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-hand-holding-heart text-danger"></i> Ver Fundaciones</h5>
              <p class="card-text">Conoce las fundaciones asociadas que apoyan a Patitas en Alerta.</p>
              <a href="/views/fundaciones/listar.php" class="btn btn-outline-primary">Ver Fundaciones</a>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
