<?php
require "includes/auth.php";

$title = "Katalog";
require "includes/header.php";
?>

<h1>Koleksi properti</h1>

<form id="search" class="search-bar flat row g-2 my-4">
    <div class="col-md-6">
        <input class="form-control" name="q" value="<?= e(teks($_GET, "q")) ?>"
            placeholder="Cari judul atau lokasi" aria-label="Cari">
    </div>

    <?php foreach (["tipe", "lokasi"] as $k): ?>
        <div class="col-6 col-md-3">
            <select class="form-select" name="<?= $k ?>" aria-label="<?= $k ?>">
                <option value="">Semua <?= $k ?></option>
                <?php foreach (opsi($k) as $o): ?>
                    <option <?= teks($_GET, $k) === $o["nama"] ? "selected" : "" ?>><?= e($o["nama"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endforeach; ?>
</form>

<div id="catalog" class="row g-4" aria-live="polite">Memuat…</div>
<div id="pages" class="d-flex gap-2 mt-5"></div>
<noscript>Aktifkan JavaScript untuk melihat katalog.</noscript>

<?php require "includes/footer.php";
