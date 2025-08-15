<?php
require_once 'Config/Conexion.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Verificar si el proyecto existe antes de eliminar
$sql = "SELECT * FROM tm_proyecto WHERE proy_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "El proyecto no existe.";
    exit;
}

// Eliminar proyecto
$delete = $conexion->prepare("DELETE FROM tm_proyecto WHERE proy_id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {
    header("Location: index.php?mensaje=eliminado");
} else {
    echo "Error al eliminar el proyecto: " . $conexion->error;
}
