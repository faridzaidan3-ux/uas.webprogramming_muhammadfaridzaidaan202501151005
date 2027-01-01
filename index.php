<?php
require "includes/auth.php";
require "includes/functions_view.php";

$title = "Beranda";
require "includes/header.php";

$tipe = opsi("tipe");
$lok = opsi("lokasi");
$baru = daftar_properti("", 3, 0)[0];
$eks = q("SELECT * FROM properti ORDER BY harga DESC LIMIT 2")->fetchAll();
?>

<section class="hero">
    <div class="container">
        <h1>Discover a Place<br>Beyond Ordinary.</h1>
        <p>Temukan hunian, ruko, dan lahan pilihan, lalu jadwalkan kunjungan sesuai waktu Anda.</p>
        <a class="btn btn-gold" href="katalog.php">Explore Properties</a>
    </div>
</section>

<div class="container">
    <form class="search-bar row g-2" action="katalog.php">
        <div class="col-md-5">
            <select class="form-select" name="lokasi" aria-label="Lokasi">
                <option value="">Semua lokasi</option>
                <?php foreach ($lok as $o): ?>
                    <option><?= e($o["nama"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <select class="form-select" name="tipe" aria-label="Tipe">
                <option value="">Semua tipe</option>
                <?php foreach ($tipe as $o): ?>
                    <option><?= e($o["nama"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-dark"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>
</div>

<section class="container sec">
    <h2>Featured Properties</h2>
    <div class="row g-4">
        <?php foreach ($baru as $p) {
            kartu($p);
        } ?>
    </div>
</section>

<section class="container sec pt-0">
    <div class="row g-5">
        <div class="col-lg-4">
            <h2>Explore Property Types</h2>
        </div>
        <div class="col-lg-8">
            <?php foreach ($tipe as $o): ?>
                <a class="row-link" href="katalog.php?tipe=<?= urlencode($o["nama"]) ?>">
                    <span><?= e($o["nama"]) ?></span>
                    <small><?= (int) $o["n"] ?> properti <i class="bi bi-arrow-right"></i></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="dark sec">
    <div class="container">
        <h2>Why Choose Luxora</h2>
        <div class="row g-4">
            <?php foreach (
                [
                    ["shield-check", "Informasi jelas", "Harga, luas, dan lokasi tertulis di setiap properti."],
                    ["calendar2-check", "Survei terjadwal", "Pilih tanggal kunjungan langsung dari halaman properti."],
                    ["gem", "Pilihan terkurasi", "Setiap daftar dikelola oleh admin kami."],
                ] as [$i, $h, $t]
            ): ?>
                <div class="col-md-4 why">
                    <i class="bi bi-<?= $i ?>"></i>
                    <h3 class="h4"><?= $h ?></h3>
                    <p><?= $t ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container sec">
    <h2>Exclusive Properties</h2>
    <div class="row g-4">
        <?php foreach ($eks as $p) {
            kartu($p, "col-lg-6");
        } ?>
    </div>
</section>

<section class="container">
    <h2>Popular Locations</h2>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($lok as $o): ?>
            <a class="btn btn-line" href="katalog.php?lokasi=<?= urlencode($o["nama"]) ?>">
                <?= e($o["nama"]) ?> (<?= (int) $o["n"] ?>)</a>
        <?php endforeach; ?>
    </div>
</section>

<section class="container sec">
    <div id="stats" class="row stats text-center" aria-live="polite">Memuat statistik…</div>
</section>

<section id="kontak" class="container pb-5">
    <div class="cta">
        <h2 class="mb-2">Contact Us</h2>
        <p>Ceritakan properti yang Anda cari.</p>
        <a class="btn btn-dark" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=faridzaidan3@gmail.com" target="_blank" rel="noopener">
            <i class="bi bi-envelope"></i> Kirim email</a>
    </div>
</section>

<?php require "includes/footer.php";
