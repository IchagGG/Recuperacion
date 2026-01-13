<?php
session_start();
include("conexion.php");

// Variable de control de rol renombrada
$modoAdministrador = isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';

// Variable de resultados renombrada
$listaAccidentes = $conexion->query("SELECT * FROM accidentes ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Accidentes de Motocicleta</title>
    <link rel="icon" type="acc-img" href="../LogoPagina.png">
    <link href="../CSS/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f4f4;
            padding-top: 110px;
        }
        h1 {
            text-align: center;
            color: #8B0000;
            margin: 30px 0;
            text-shadow: 2px 2px 4px #c7a297;
        }
        .card {
            border-left: 6px solid #8b1313;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.15);
            transition: transform .3s;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .label {
            font-weight: bold;
            color: #8b1313;
        }
        .acc-img {
            height: 180px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="container">

    <?php if ($modoAdministrador) { ?>
        <div class="text-end mb-4">
            <a href="crear_accidente.php" class="btn btn-danger">
                Agregar Accidente
            </a>
        </div>
    <?php } ?>

<h1>Accidentes de Motocicleta</h1>

<div class="container">

<?php while($accidenteItem = $listaAccidentes->fetch_assoc()) { ?>
    <div class="card mb-4">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?php echo $accidenteItem['imagen']; ?>" class="img-fluid acc-img rounded-start">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <p><span class="label">ID:</span> <?php echo $accidenteItem['id']; ?></p>
                    <p><span class="label">Fecha:</span> <?php echo $accidenteItem['fecha']; ?></p>
                    <p><span class="label">Motociclista:</span> <?php echo $accidenteItem['motociclista']; ?></p>
                    <p><span class="label">Descripción:</span> <?php echo $accidenteItem['descripcion']; ?></p>
                    <p><span class="label">Gravedad:</span> <?php echo $accidenteItem['gravedad']; ?></p>
                </div>
            </div>
        </div>
        
        <?php if ($modoAdministrador) { ?>
        <a href="eliminar_accidente.php?id=<?php echo $accidenteItem['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('¿Eliminar este accidente?');">
           Eliminar
        </a>
        <?php } ?>
    </div>
<?php } ?>

</div>

<footer>
    </footer>
</body>
</html>