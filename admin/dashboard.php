<?php
require "../includes/auth.php";
require_login();

$title = "Dashboard";
require "../includes/header.php";

$n = fn($s) => (int) q($s)->fetchColumn();
?>

<h1>Dashboard</h1>

<!-- Ringkasan angka -->
<div class="row g-3 my-3">
    <?php foreach (
        [
            "Total properti" => "SELECT COUNT(*) FROM properti",
            "Permintaan survei" => "SELECT COUNT(*) FROM survei",
            "Lokasi" => "SELECT COUNT(DISTINCT lokasi) FROM properti",
            "Kategori" => "SELECT COUNT(DISTINCT tipe) FROM properti",
        ] as $l => $s
    ): ?>
        <div class="col-6 col-lg-3">
            <div class="card p-3">
                <small><?= $l ?></small>
                <span class="display-6 serif"><?= $n($s) ?></span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <h2 class="h4">Properti terbaru</h2>
        <div class="table-responsive">
            <table class="table">
                <?php foreach (daftar_properti("", 5, 0)[0] as $p): ?>
                    <tr>
                        <td>
                            <a href="properti_form.php?id=<?= (int) $p["id_properti"] ?>"><?= e($p["judul"]) ?></a>
                        </td>
                        <td><?= rp($p["harga"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <div class="col-xl-6">
        <h2 class="h4">Survei terbaru</h2>
        <div class="table-responsive">
            <table class="table">
                <?php foreach (
                    q(
                        "SELECT s.nama,s.tanggal_survei,p.judul "
                        . "FROM survei s JOIN properti p ON p.id_properti=s.id_properti "
                        . "ORDER BY s.id_survei DESC LIMIT 5"
                    )->fetchAll() as $r
                ): ?>
                    <tr>
                        <td><?= e($r["nama"]) ?></td>
                        <td><?= e($r["judul"]) ?></td>
                        <td><?= e($r["tanggal_survei"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <a href="survei.php">Lihat semua survei</a>
    </div>
</div>

<?php require "../includes/footer.php";
