<?php
require_once 'Config/Conexion.php';

$sql = "SELECT * FROM tm_proyecto ORDER BY proy_id DESC";
$resultado = $conexion->query($sql);

$mensaje = '';
if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case 'creado':
            $mensaje = "Proyecto creado exitosamente.";
            break;
        case 'actualizado':
            $mensaje = "Proyecto actualizado correctamente.";
            break;
        case 'eliminado':
            $mensaje = "Proyecto eliminado.";
            break;
    }
}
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

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Lista de Proyectos</h2>
            <a href="/proyectos/crear.php" class="btn btn-success mb-3">
                <i class="fas fa-plus-circle"></i>
                Agregar Proyecto</a>
        </div>
        <?php if ($mensaje): ?>
            <div id="mensaje-alerta" class="alert alert-success">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['proy_id'] ?></td>
                        <td><?= $row['proy_nom'] ?></td>
                        <td><?= $row['proy_slug'] ?></td>
                        <td><?= $row['proy_date'] ?></td>
                        <td>
                            <a href="ver.php?id=<?= $row['proy_id'] ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="editar.php?id=<?= $row['proy_id'] ?>" class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="eliminar.php?id=<?= $row['proy_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este proyecto?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
<script>
    setTimeout(() => {
        const alerta = document.getElementById("mensaje-alerta");
        if (alerta) {
            alerta.style.transition = "opacity 0.5s ease";
            alerta.style.opacity = "0";
            setTimeout(() => alerta.remove(), 500);
        }
    }, 2000);
</script>

</html>