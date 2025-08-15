<?php
require_once '../Config/Conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proy_id = intval($_POST['proy_id']);

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $nombre = uniqid() . "_" . basename($_FILES['imagen']['name']);
        $ruta = "../uploads/" . $nombre;

        if (!file_exists("../uploads")) {
            mkdir("../uploads", 0777, true);
        }

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $path_bd = "uploads/" . $nombre;
            $sql = "INSERT INTO tm_imagen (proy_id, ima_path) VALUES (?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("is", $proy_id, $path_bd);
            $stmt->execute();
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'No se pudo mover la imagen.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Archivo no válido.']);
    }
}
