<?php
require "../includes/auth.php";
require_login();

// Hapus properti
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    hanya_post();
    $h = (int) ($_POST["id"] ?? 0);

    if ($p = ambil_properti($h)) {
        q("DELETE FROM properti WHERE id_properti=?", [$h]);
        hapus_foto($p["foto"]);
        flash("Properti dihapus.");
    }

    header("Location: properti.php");
    exit();
}

$cari = teks($_GET, "q");
$page = max(1, (int) ($_GET["page"] ?? 1));
[$list, $total] = daftar_properti($cari, 5, ($page - 1) * 5);
$ns = q("SELECT COUNT(*) FROM survei")->fetchColumn();

$title = "Properti";
require "../includes/header.php";
?>

<h1 class="fw-bold">Kelola properti</h1>
<p><?= $total ?> properti, <?= (int) $ns ?> pengajuan survei.</p>

<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <a class="btn btn-gold" href="properti_form.php">Tambah properti</a>
    <form class="d-flex gap-2">
        <input class="form-control" name="q" value="<?= e($cari) ?>" aria-label="Cari">
        <button class="btn btn-outline-dark">Cari</button>
    </form>
</div>

<div class="table-responsive">
    <table class="table bg-white align-middle">
        <tr>
            <th>Judul</th>
            <th>Lokasi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($list as $p): ?>
            <?php $i = (int) $p["id_properti"]; ?>
            <tr>
                <td><?= e($p["judul"]) ?></td>
                <td><?= e($p["lokasi"]) ?></td>
                <td><?= rp($p["harga"]) ?></td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-dark" href="properti_form.php?id=<?= $i ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-secondary" href="survei.php?id=<?= $i ?>">Survei</a>
                    <form method="post" onsubmit="return confirm('Hapus properti beserta surveinya?')">
                        <?= csrf() ?>
                        <input type="hidden" name="id" value="<?= $i ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php for ($n = 1; $n <= ceil($total / 5); $n++): ?>
    <a class="btn btn-sm <?= $n === $page ? "btn-dark" : "btn-outline-dark" ?>"
        href="?<?= e(http_build_query(["q" => $cari, "page" => $n])) ?>"><?= $n ?></a>
<?php endfor; ?>

<?php require "../includes/footer.php";
