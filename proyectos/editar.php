<?php
require_once 'Config/Conexion.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$mensaje = "";

// Obtener datos actuales del proyecto
$sql = "SELECT * FROM tm_proyecto WHERE proy_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$proyecto = $resultado->fetch_assoc();

if (!$proyecto) {
    echo "Proyecto no encontrado.";
    exit;
}

// Actualizar datos si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proy_nom = trim($_POST['proy_nom']);
    $proy_slug = trim($_POST['proy_slug']);
    $proy_date = $_POST['proy_date'];

    if ($proy_nom && $proy_slug && $proy_date) {
        $update = $conexion->prepare("UPDATE tm_proyecto SET proy_nom = ?, proy_slug = ?, proy_date = ? WHERE proy_id = ?");
        $update->bind_param("sssi", $proy_nom, $proy_slug, $proy_date, $id);

        if ($update->execute()) {
            $mensaje = "Proyecto actualizado correctamente.";
            // Refrescamos los datos para mostrar el nuevo contenido
            $proyecto['proy_nom'] = $proy_nom;
            $proyecto['proy_slug'] = $proy_slug;
            $proyecto['proy_date'] = $proy_date;
        } else {
            $mensaje = "Error al actualizar el proyecto: " . $conexion->error;
        }

        $update->close();
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
    header("Location: index.php?mensaje=actualizado");
    exit;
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
        <h2>Editar Proyecto</h2>
        <?php if ($mensaje): ?>
            <div class="alert alert-info"><?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="proy_nom" class="form-label">Nombre del Proyecto</label>
                <input type="text" name="proy_nom" id="proy_nom" class="form-control" value="<?= htmlspecialchars($proyecto['proy_nom']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="proy_slug" class="form-label">Slug del Proyecto</label>
                <input type="text" name="proy_slug" id="proy_slug" class="form-control" value="<?= htmlspecialchars($proyecto['proy_slug']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="proy_date" class="form-label">Fecha</label>
                <input type="date" name="proy_date" id="proy_date" class="form-control" value="<?= $proyecto['proy_date'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</body>

</html>