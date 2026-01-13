<?php
session_start();
if ($_SESSION['rol'] !== 'admin') {
    header("Location: accidentes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Accidente</title>
    <link rel="icon" type="image/jpeg" href="../rino.jepg">
    <link href="../CSS/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url(../cbtis.jpeg);
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h3 class="text-center mb-4" style="color: #8B0000;">Registrar Nuevo Accidente</h3>

    <form action="guardar_accidente.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Fecha del incidente</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <input type="text" name="motociclista" class="form-control" placeholder="Nombre del Motociclista" required>
        </div>

        <div class="mb-3">
            <textarea name="descripcion" class="form-control" placeholder="Descripción de los hechos" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nivel de Gravedad</label>
            <select name="gravedad" class="form-control" required>
                <option>Baja</option>
                <option>Media</option>
                <option>Alta</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Evidencia (Foto)</label>
            <input type="file" name="imagen" class="form-control" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-danger">Guardar Registro</button>
            <a href="accidentes.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>