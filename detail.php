<?php
require "includes/auth.php";

$id = (int) ($_GET["id"] ?? 0);
$p = ambil_properti($id);

if (!$p) {
    http_response_code(404);
    $title = "Tidak ditemukan";
    require "includes/header.php";
    echo '<div class="text-center py-5"><p class="display-1 serif">404</p><h1>Properti tidak ditemukan</h1><p>Properti ini mungkin sudah tidak tersedia.</p><a class="btn btn-gold" href="katalog.php">Lihat properti lain</a></div>';
    require "includes/footer.php";
    exit();
}

$err = [];
$msg = "";
$old = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $old = $_POST;
    $h = proses_survei(["id_properti" => $id] + $_POST);

    if ($h["ok"]) {
        flash("Survei berhasil diajukan.");
        header("Location: detail.php?id=$id");
        exit();
    }

    http_response_code($h["kode"]);
    $err = $h["errors"];
    $msg = $h["pesan"];
}

$title = $p["judul"];
require "includes/header.php";
?>

<a href="katalog.php">Kembali ke katalog</a>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <img class="cover rounded-4" src="<?= e($p["foto"]) ?>" alt="<?= e($p["judul"]) ?>"><span class="badge badge-tipe mt-3"><?= e($p["tipe"]) ?></span>
        <h1 class="fw-bold mt-2"><?= e($p["judul"]) ?></h1>
        <p class="text-muted"><?= e($p["lokasi"]) ?>, luas <?= (int) $p["luas"] ?> m²</p>
        <p class="h2 price"><?= rp($p["harga"]) ?></p>
        <hr>
        <h2 class="h4">Deskripsi</h2>
        <p><?= nl2br(e($p["deskripsi"])) ?></p>
    </div>

    <div class="col-lg-5">
        <div class="card p-4 sticky-lg-top form-card">
            <h2 class="h4">Schedule a Property Viewing</h2>
            <p class="text-muted small">Minimal besok, bukan hari Minggu. Satu email satu kali per properti.</p>
            <div id="notice" role="status" class="text-danger mb-2"><?= e($msg) ?></div>

            <form id="survey" method="post" novalidate>
                <?= csrf() ?>
                <input type="hidden" name="id_properti" value="<?= $id ?>">

                <?php foreach (
                    [
                        "nama" => ["Nama lengkap", "text"],
                        "telepon" => ["Nomor telepon", "tel"],
                        "email" => ["Email", "email"],
                        "tanggal_survei" => ["Tanggal survei", "date"],
                        "pesan" => ["Pesan (opsional)", "textarea"],
                    ]
                    as $k => [$label, $type]
                ):
                    $c = "form-control" . (isset($err[$k]) ? " is-invalid" : ""); ?>
                    <div class="mb-2">
                        <label class="form-label" for="<?= $k ?>"><?= $label ?></label>

                        <?php if ($type === "textarea"): ?>
                            <textarea class="<?= $c ?>" id="<?= $k ?>" name="<?= $k ?>"><?= e(teks($old, $k)) ?></textarea>
                        <?php else: ?>
                            <input class="<?= $c ?>" type="<?= $type ?>" id="<?= $k ?>" name="<?= $k ?>" value="<?= e(teks($old, $k)) ?>">
                        <?php endif; ?>

                        <div class="invalid-feedback" data-error="<?= $k ?>"><?= e($err[$k] ?? "") ?></div>
                    </div><?php
                endforeach; ?>

                <button class="btn btn-gold w-100 mt-2">Ajukan survei</button>
            </form>
        </div>
    </div>
</div>

<?php require "includes/footer.php";
