<?php
require_once 'Config/Conexion.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM tm_proyecto WHERE proy_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Proyecto no encontrado.";
    exit;
}

$proyecto = $resultado->fetch_assoc();

// Obtener imagen si existiera
$sqlImg = "SELECT * FROM tm_imagen WHERE proy_id = ?";
$stmtImg = $conexion->prepare($sqlImg);
$stmtImg->bind_param("i", $id);
$stmtImg->execute();
$imgResult = $stmtImg->get_result();
$imagen = $imgResult->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Conexos - Instalaciones Eléctricas del Noroeste S.R.L</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Instalaciones Eléctricas del Noroeste S.R.L" name="keywords">
    <meta content="Conexos" name="keywords">
    <link href="../img/logo.jpeg" rel="icon">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h1>Detalle del Proyecto</h1>

    <div class="card">
        <!-- <?php if ($imagen): ?>
            <img src="<?= $imagen['ima_path'] ?>" class="card-img-top" alt="Imagen del proyecto">
        <?php endif; ?> -->

        <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($proyecto['proy_nom']) ?></h5>
            <p class="card-text"><strong>Fecha:</strong> <?= $proyecto['proy_date'] ?></p>
            <p class="card-text"><strong>Slug:</strong> <?= htmlspecialchars($proyecto['proy_slug']) ?></p>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>
    </div>
    <div class="card mt-5">
        <div class="card-body">
            <h3>Imágenes del Proyecto</h3>

            <form id="form-subir" enctype="multipart/form-data">
                <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png">
                <input type="hidden" name="proy_id" value="<?= $proyecto['proy_id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-image"></i>
                    Subir Imagen</button>
            </form>
            <hr>
            <div id="galeria" class="row mt-3"></div>
        </div>
    </div>
</body>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const proy_id = <?= $proyecto['proy_id'] ?>;
        const galeria = document.getElementById('galeria');

        // Cargar imágenes
        function cargarImagenes() {
            fetch("ajax/listar_imagenes.php?proy_id=" + proy_id)
                .then(res => res.text())
                .then(html => galeria.innerHTML = html);
        }

        cargarImagenes();

        // Subir imagen
        document.getElementById('form-subir').addEventListener('submit', e => {
            e.preventDefault();
            const formData = new FormData(e.target);

            fetch("ajax/subir_imagen.php", {
                    method: "POST",
                    body: formData
                }).then(res => res.json())
                .then(data => {
                    if (data.success) {
                        cargarImagenes();
                        e.target.reset();
                    } else {
                        alert(data.error);
                    }
                });
        });

        // Eliminar imagen (delegado)
        galeria.addEventListener("click", e => {
            if (e.target.classList.contains("btn-eliminar")) {
                const id = e.target.dataset.id;
                if (confirm("¿Eliminar esta imagen?")) {
                    fetch("ajax/eliminar_imagen.php?id=" + id)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                cargarImagenes();
                            } else {
                                alert(data.error);
                            }
                        });
                }
            }
        });
    });
</script>

</html>