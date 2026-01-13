<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../inicio.php");
    exit();
}

include("../conexion.php");

$queryMensajes = "SELECT * FROM contacto_reportes ORDER BY fecha DESC";
$listaMensajes = $conexion->query($queryMensajes);

$conteoTotal = $conexion->query("SELECT COUNT(*) total FROM contacto_reportes")->fetch_assoc()['total'];
$conteoCascos = $conexion->query("SELECT COUNT(*) total FROM contacto_reportes WHERE motivo='Consulta sobre cascos'")->fetch_assoc()['total'];
$conteoPeligro = $conexion->query("SELECT COUNT(*) total FROM contacto_reportes WHERE motivo='Reporte de zona peligrosa'")->fetch_assoc()['total'];
$conteoMejoras = $conexion->query("SELECT COUNT(*) total FROM contacto_reportes WHERE motivo='Sugerencia de mejora'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Reportes</title>
    <link rel="icon" type="image/jpeg" href="../../rino.jepg">
    <link rel="stylesheet" href="../../CSS/bootstrap.min.css">
    <link rel="stylesheet" href="cssMensajes_Reportes.css">
</head>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
       
        background-image: url(../../cbtis.jpeg);
        background-position: center;
        background-size: cover;
        background-attachment: fixed; 
        min-height: 100vh;
    }
    .card {
        background-color: rgba(255, 255, 255, 0.95); 
    }
</style>
<body>

<nav class="navbar navbar-dark admin-navbar mb-4 shadow-sm p-3">
    <div class="container-fluid">
        <h4 class="mb-0">Admin Dashboard | Reportes</h4>
        <a href="../../inicio.php" class="btn btn-outline-light btn-sm">Volver al Inicio</a>
    </div>
</nav>

<div class="container">
    
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm stat-card">
                <h5>Total</h5>
                <strong><?php echo $conteoTotal; ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm stat-card">
                <h5>Cascos</h5>
                <strong><?php echo $conteoCascos; ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm stat-card">
                <h5>Zonas Peligro</h5>
                <strong><?php echo $conteoPeligro; ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm stat-card">
                <h5>Sugerencias</h5>
                <strong><?php echo $conteoMejoras; ?></strong>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4 panel-title">Buzón de Entrada</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Motivo</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($msgItem = $listaMensajes->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $msgItem['nombre']; ?></td>
                            <td><?php echo $msgItem['email']; ?></td>
                            <td><?php echo $msgItem['motivo']; ?></td>
                            <td><?php echo $msgItem['mensaje']; ?></td>
                            <td><?php echo $msgItem['fecha']; ?></td>
                            <td>
                                <form action="Eliminar-Reporte.php" method="POST" onsubmit="return confirm('¿Eliminar este reporte?');">
                                    <input type="hidden" name="id" value="<?php echo $msgItem['id']; ?>">
                                    <button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>