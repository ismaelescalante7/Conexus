<?php
require_once '../Config/Conexion.php';

$id = intval($_GET['id']);

$sql = "SELECT ima_path FROM tm_imagen WHERE ima_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$img = $res->fetch_assoc();

if ($img) {
    $ruta = "../" . $img['ima_path'];
    if (file_exists($ruta)) {
        unlink($ruta); // Elimina archivo
    }

    $delete = $conexion->prepare("DELETE FROM tm_imagen WHERE ima_id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Imagen no encontrada.']);
}
