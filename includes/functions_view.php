<?php

function kartu($p, $col = "col-md-6 col-lg-4")
{
    ?>
    <div class="<?= $col ?>">
        <a class="prop" href="detail.php?id=<?= (int) $p["id_properti"] ?>">
            <figure>
                <img src="<?= e($p["foto"]) ?>" alt="<?= e($p["judul"]) ?>">
                <figcaption><?= e($p["tipe"]) ?></figcaption>
            </figure>

            <h3><?= e($p["judul"]) ?></h3>
            <p>
                <i class="bi bi-geo-alt"></i> <?= e($p["lokasi"]) ?><span class="ms-3"><i
                    class="bi bi-bounding-box"></i> <?= (int) $p["luas"] ?> m²</span>
            </p>

            <div class="d-flex justify-content-between">
                <strong><?= rp($p["harga"]) ?></strong>
                <span class="view">View Property <i class="bi bi-arrow-up-right"></i></span>
            </div>
        </a>
    </div>
    <?php
}
