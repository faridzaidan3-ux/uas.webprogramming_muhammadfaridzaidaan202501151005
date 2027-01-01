<?php
require "../includes/auth.php";
require_login();

// Ubah status atau hapus pengajuan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    hanya_post();
    if (isset($_POST["ubah"])) {
        $status = teks($_POST, "status");
        if (in_array($status, ["baru", "dikonfirmasi", "selesai", "batal"], true)) {
            q("UPDATE survei SET status=? WHERE id_survei=?", [$status, (int) $_POST["ubah"]]);
            flash("Status survei diperbarui.");
        }
    } else {
        q("DELETE FROM survei WHERE id_survei=?", [(int) ($_POST["hapus"] ?? 0)]);
        flash("Pengajuan survei dihapus.");
    }
    header("Location: survei.php?" . ($_SERVER["QUERY_STRING"] ?? ""));
    exit();
}

// Filter dan halaman
$id = (int) ($_GET["id"] ?? 0);
$cari = teks($_GET, "q");
$page = max(1, (int) ($_GET["page"] ?? 1));
$l = "%$cari%";

$from = " FROM survei s JOIN properti p ON p.id_properti=s.id_properti"
    . " WHERE (s.nama LIKE ? OR s.email LIKE ?)";
$a = [$l, $l];

if ($id) {
    $from .= " AND s.id_properti=?";
    $a[] = $id;
}

$total = (int) q("SELECT COUNT(*)" . $from, $a)->fetchColumn();
$rows = q("SELECT s.*,p.judul" . $from . " ORDER BY s.id_survei DESC LIMIT 5 OFFSET ?", [
    ...$a,
    ($page - 1) * 5,
])->fetchAll();

$title = "Daftar survei";
require "../includes/header.php";
?>

<h1 class="fw-bold">Daftar survei</h1>

<form class="row g-2 mb-3">
    <div class="col-md-4">
        <select class="form-select" name="id" aria-label="Properti">
            <option value="0">Semua properti</option>
            <?php foreach (q("SELECT id_properti,judul FROM properti ORDER BY judul")->fetchAll() as $p): ?>
                <option value="<?= (int) $p["id_properti"] ?>" <?= $id === (int) $p["id_properti"] ? "selected" : "" ?>>
                    <?= e($p["judul"]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <input class="form-control" name="q" value="<?= e($cari) ?>" placeholder="Nama atau email" aria-label="Cari">
    </div>
    <div class="col-auto">
        <button class="btn btn-dark">Terapkan</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table bg-white">
        <tr>
            <th>Properti</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Tanggal</th>
            <th>Pesan</th>
            <th>Status</th>
            <th></th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <?php foreach (["judul", "nama", "email", "telepon", "tanggal_survei", "pesan"] as $k): ?>
                    <td><?= e($r[$k]) ?></td>
                <?php endforeach; ?>
                <td>
                    <form method="post" class="d-flex gap-2">
                        <?= csrf() ?>
                        <select class="form-select form-select-sm w-auto" name="status" aria-label="Status">
                            <?php foreach (["baru", "dikonfirmasi", "selesai", "batal"] as $st): ?>
                                <option <?= $r["status"] === $st ? "selected" : "" ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-outline-dark" name="ubah" value="<?= (int) $r["id_survei"] ?>">Ubah</button>
                    </form>
                </td>
                <td>
                    <form method="post" onsubmit="return confirm('Hapus pengajuan ini?')">
                        <?= csrf() ?>
                        <button class="btn btn-sm btn-danger" name="hapus" value="<?= (int) $r["id_survei"] ?>">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php for ($n = 1; $n <= ceil($total / 5); $n++): ?>
    <a class="btn btn-sm <?= $n === $page ? "btn-dark" : "btn-outline-dark" ?>"
        href="?<?= e(http_build_query(["id" => $id, "q" => $cari, "page" => $n])) ?>"><?= $n ?></a>
<?php endfor; ?>

<?php require "../includes/footer.php";
