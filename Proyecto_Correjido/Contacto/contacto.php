<?php
include("conexion.php");

$mensajeEnviado = false; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nameInput = $_POST['nombre'];
    $mailInput = $_POST['email'];
    $reasonInput = $_POST['motivo'];
    $msgBody = $_POST['mensaje'];

    $insertContacto = "INSERT INTO contacto_reportes (nombre, email, motivo, mensaje)
                       VALUES ('$nameInput', '$mailInput', '$reasonInput', '$msgBody')";

    if ($conexion->query($insertContacto)) {
        $mensajeEnviado = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="icon" type="image/jpeg" href="../rino.jepg">
    <link rel="stylesheet" href="../CSS/bootstrap.min.css">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4; 
            margin: 0;
            padding-top: 110px;
        }
        .btn-vino {
            background-color: #7a0c25;
            color: white;
        }
        .btn-vino:hover {
            background-color: #5a091b;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4" style="color: #7a0c25;">Contáctanos</h2>

            <?php if ($mensajeEnviado): ?>
                <div class="alert alert-success text-center">
                    ¡Gracias! Tu mensaje ha sido enviado correctamente.
                </div>
            <?php endif; ?>

            <form action="contacto.php" method="POST" class="bg-white p-4 shadow rounded">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Motivo</label>
                    <select class="form-select" name="motivo" required>
                        <option value="">Selecciona una opción</option>
                        <option>Consulta sobre cascos</option>
                        <option>Reporte de zona peligrosa</option>
                        <option>Sugerencia de mejora</option> <option>Otro</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea class="form-control" name="mensaje" rows="4" required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-vino">
                        Enviar mensaje
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../JS/bootstrap.bundle.min.js"></script>
</body>
<footer>
    <p class="text-center mt-4">Proyecto escolar - Seguridad Vial para Motociclistas | Equipo Base</p>
</footer>
</html>