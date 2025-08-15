<div class="row">
    <?php
    $sqlNew = "SELECT * FROM tm_imagen WHERE proy_id = {$row['proy_id']}";
    $images = $conexion->query($sqlNew)->fetch_all();
    $url = 'proyectos/';
    // $url = 'http://instalacioneselectricasdelnoroeste.com/';
    $localUrl = 'http://localhost/Proyectos/';
    foreach ($images as $image): ?>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
            <div class="blog-item">
                <div class="blog-img">
                    <img src="<?php echo $url . $image[2] ?>" alt="Image">
                </div>
            </div>
        </div>
    <?php endforeach; ?>

</div>