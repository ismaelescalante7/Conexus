<?php
require_once '../Config/Conexion.php';

$proy_id = intval($_GET['proy_id']);
$sql = "SELECT * FROM tm_imagen WHERE proy_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $proy_id);
$stmt->execute();
$result = $stmt->get_result();

while ($img = $result->fetch_assoc()): ?>
    <div class="col-md-3 mb-4">
        <div class="card h-100 text-center shadow-sm">
            <img src="<?= $img['ima_path'] ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
            <div class="card-body p-2">
                <button class="btn btn-sm btn-danger btn-eliminar" data-id="<?= $img['ima_id'] ?>">Eliminar</button>
            </div>
        </div>
    </div>
<?php endwhile; ?>
