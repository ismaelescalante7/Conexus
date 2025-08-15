<div class="row">
    <?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    include "./proyectos/Config/Conexion.php";
    $sql = "SELECT * FROM tm_proyecto";
    $mysqli = $conexion->query($sql);
    $url = 'proyectos/';
    // $url = 'http://instalacioneselectricasdelnoroeste.com/';
    $localUrl = 'http://localhost/Proyectos/';
    while ($row = $mysqli->fetch_assoc()) {
        $sqlNew = "SELECT * FROM tm_imagen WHERE proy_id = {$row['proy_id']} ORDER BY ima_id ASC LIMIT 1";
        $images = $conexion->query($sqlNew);
    ?>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
            <div class="blog-item">
                <div class="blog-img">
                    <?php if ($images && $images->num_rows > 0): ?>
                        <?php while ($img = $images->fetch_assoc()): ?>
                            <div class="blog-img" style="width: 100%; height: 250px; overflow: hidden;">
                                <img src="<?php echo "$url" . $img['ima_path']; ?>"
                                    alt="Imagen del proyecto"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No hay imagenes</p>
                    <?php endif; ?>
                </div>

                <div class="blog-meta">
                    <p>Fecha:<?php echo $row['proy_date'] ?></p>
                </div>
                <div class="blog-text">
                    <p>
                        <a style=" object-fit: cover;" href="./proyecto.php?name=<?php echo $row['proy_slug'] ?>"><?php echo $row['proy_nom'] ?>
                            <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    <?php } ?>
</div>