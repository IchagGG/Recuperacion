<?php
session_start();
$currentUser = $_SESSION['usuario'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Casco - Seguridad Vial</title>
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="rino.jepg">
    <style>
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark">
    <div class="container">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-center align-items-center">
                 <?php if ($currentUser): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle btn btn-outline-light user-btn" href="#" role="button" data-bs-toggle="dropdown">
                        Hola, <?php echo htmlspecialchars($currentUser); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item text-danger" href="PHP/cerrar_sesion.php">Cerrar Sesión</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link btn btn-light login-btn" href="login.php">Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item">
             <img src="IMAGENES/descarga.jepg" class="d-block w-100" alt="Taller de Mecánica">
            <div class="carousel-caption">
                <h5>Mantenimiento Preventivo</h5>
                <p>Una moto en buen estado es una moto segura.</p>
            </div>
        </div>
    </div>
     </div>

<script src="JS/bootstrap.bundle.min.js"></script>
</body>
</html>