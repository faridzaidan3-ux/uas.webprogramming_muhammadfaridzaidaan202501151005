<?php require "../includes/auth.php";
require_login();

$id = (int) ($_GET["id"] ?? 0);
$p = $id
    ? ambil_properti($id)
    : [
        "judul" => "",
        "tipe" => "",
        "lokasi" => "",
        "harga" => "",
        "luas" => "",
        "deskripsi" => "",
        "foto" => "assets/images/hero.webp",
    ];
if (!$p) {
    http_response_code(404);
    exit("Tidak ditemukan.");
}

$err = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    [$v, $err] = validasi_properti($_POST);
    $foto = $p["foto"];
    $f = $_FILES["foto"] ?? null;
    $ext = null;
    if ($f && $f["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($f["error"] !== UPLOAD_ERR_OK || $f["size"] > 2000000) {
            $err["foto"] = "Unggah gagal atau lebih dari 2 MB.";
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
            $ext =
                ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"][$mime] ??
                null;
            if (!$ext) {
                $err["foto"] = "Hanya JPG, PNG, atau WEBP.";
            }
        }
    }

    if (!$err && $ext) {
        $foto = "uploads/" . bin2hex(random_bytes(16)) . ".$ext";
        if (!move_uploaded_file($f["tmp_name"], "../$foto")) {
            $err["foto"] = "Foto gagal disimpan.";
        }
    }

    if (!$err) {
        $a = [
            $v["judul"],
            $v["tipe"],
            $v["lokasi"],
            $v["harga"],
            $v["luas"],
            $v["deskripsi"],
            $foto,
        ];
        if ($id) {
            q(
                "UPDATE properti SET judul=?,tipe=?,lokasi=?,harga=?,luas=?,deskripsi=?,foto=? WHERE id_properti=?",
                [...$a, $id]
            );
            if ($foto !== $p["foto"]) {
                hapus_foto($p["foto"]);
            }
        } else {
            q(
                "INSERT INTO properti(judul,tipe,lokasi,harga,luas,deskripsi,foto) VALUES(?,?,?,?,?,?,?)",
                $a
            );
        }
        flash("Properti disimpan.");
        header("Location: properti.php");
        exit();
    }
    foreach (["judul", "tipe", "lokasi", "harga", "luas", "deskripsi"] as $k) {
        $p[$k] = teks($_POST, $k);
    }
}

$title = $id ? "Edit properti" : "Tambah properti";
require "../includes/header.php";
?>
<div class="card p-4 mx-auto" style="max-width:640px">
    <h1 class="h3"><?= $title ?></h1>

    <form method="post" enctype="multipart/form-data" novalidate>
        <?= csrf() ?>

        <?php foreach (
            [
                "judul" => "Judul",
                "tipe" => "Tipe",
                "lokasi" => "Lokasi",
                "harga" => "Harga (Rp)",
                "luas" => "Luas (m²)",
                "deskripsi" => "Deskripsi",
                "foto" => "Foto (maks 2 MB)",
            ] as $k => $label
        ): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $k ?>"><?= $label ?></label>

                <?php if ($k === "deskripsi"): ?>
                    <textarea class="form-control <?= isset($err[$k]) ? "is-invalid" : "" ?>"
                        id="deskripsi" name="deskripsi" rows="4"><?= e($p[$k]) ?></textarea>
                <?php else: ?>
                    <input class="form-control <?= isset($err[$k]) ? "is-invalid" : "" ?>"
                        id="<?= $k ?>" name="<?= $k ?>"
                        <?= $k === "foto"
                            ? 'type="file" accept="image/jpeg,image/png,image/webp"'
                            : 'value="' . e($p[$k]) . '"' ?>>
                <?php endif; ?>

                <div class="invalid-feedback d-block"><?= e($err[$k] ?? "") ?></div>
            </div>
        <?php endforeach; ?>

        <img id="preview" class="img-fluid mb-3" style="max-height:220px"
            src="../<?= e($p["foto"]) ?>" alt="Pratinjau foto"><br>
        <button class="btn btn-gold">Simpan properti</button>
        <a class="btn btn-link" href="properti.php">Batal</a>
    </form>
</div>

<?php require "../includes/footer.php";
