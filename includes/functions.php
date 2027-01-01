<?php
require_once __DIR__ . "/db.php";

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
}

function rp($n)
{
    return "Rp" . number_format((int) $n, 0, ",", ".");
}

function teks($d, $k)
{
    return isset($d[$k]) && is_scalar($d[$k]) ? trim((string) $d[$k]) : "";
}

function ambil_properti($id)
{
    return q("SELECT * FROM properti WHERE id_properti=?", [(int) $id])->fetch();
}

function daftar_properti($cari, $limit, $off, $tipe = "", $lokasi = "")
{
    $l = "%$cari%";
    $w = " FROM properti WHERE (judul LIKE ? OR lokasi LIKE ?)";
    $a = [$l, $l];
    if ($tipe !== "") {
        $w .= " AND tipe=?";
        $a[] = $tipe;
    }
    if ($lokasi !== "") {
        $w .= " AND lokasi=?";
        $a[] = $lokasi;
    }
    return [
        q("SELECT *" . $w . " ORDER BY id_properti DESC LIMIT ? OFFSET ?", [
            ...$a,
            (int) $limit,
            (int) $off,
        ])->fetchAll(),
        (int) q("SELECT COUNT(*)" . $w, $a)->fetchColumn(),
    ];
}

function opsi($kol)
{
    $kol = $kol === "tipe" ? "tipe" : "lokasi";
    return q(
        "SELECT $kol nama,COUNT(*) n FROM properti GROUP BY $kol ORDER BY n DESC,$kol"
    )->fetchAll();
}

function validasi_properti($d)
{
    $v = [];
    $err = [];
    foreach (["judul", "tipe", "lokasi"] as $k) {
        $v[$k] = teks($d, $k);
        if ($v[$k] === "" || mb_strlen($v[$k]) > 150) {
            $err[$k] = "Wajib diisi, maksimal 150 karakter.";
        }
    }
    foreach (["harga" => 999999999999, "luas" => 10000000] as $k => $max) {
        $n = filter_var(teks($d, $k), FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1, "max_range" => $max],
        ]);
        if ($n === false) {
            $err[$k] = "Harus bilangan bulat positif yang wajar.";
        }
        $v[$k] = $n === false ? 0 : $n;
    }
    $v["deskripsi"] = teks($d, "deskripsi");
    if ($v["deskripsi"] === "" || mb_strlen($v["deskripsi"]) > 3000) {
        $err["deskripsi"] = "Wajib diisi, maksimal 3000 karakter.";
    }
    return [$v, $err];
}

// Satu sumber aturan bisnis: dipakai detail.php dan api/survei.php
function proses_survei($d)
{
    $id = (int) teks($d, "id_properti");
    if (!ambil_properti($id)) {
        return [
            "ok" => false,
            "kode" => 404,
            "pesan" => "Properti tidak ditemukan.",
            "errors" => [],
        ];
    }

    $nama = teks($d, "nama");
    $tel = teks($d, "telepon");
    $email = strtolower(teks($d, "email"));
    $tgl = teks($d, "tanggal_survei");
    $pesan = teks($d, "pesan");
    $err = [];

    if ($nama === "" || mb_strlen($nama) > 100) {
        $err["nama"] = "Nama wajib diisi, maksimal 100 karakter.";
    }
    if (!preg_match('/^[0-9+ -]{8,25}$/', $tel)) {
        $err["telepon"] = "Telepon 8–25 karakter berupa angka.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $err["email"] = "Format email tidak valid.";
    }
    $t = DateTime::createFromFormat("!Y-m-d", $tgl);
    if (!$t || $t->format("Y-m-d") !== $tgl) {
        $err["tanggal_survei"] = "Tanggal tidak valid.";
    } elseif ($tgl < date("Y-m-d", strtotime("tomorrow"))) {
        $err["tanggal_survei"] = "Tanggal survei minimal besok.";
    } elseif ($t->format("w") === "0") {
        $err["tanggal_survei"] = "Survei tidak tersedia pada hari Minggu.";
    }
    if (mb_strlen($pesan) > 2000) {
        $err["pesan"] = "Pesan maksimal 2000 karakter.";
    }

    if ($err) {
        return [
            "ok" => false,
            "kode" => 422,
            "pesan" => "Periksa kembali isian Anda.",
            "errors" => $err,
        ];
    }

    try {
        q(
            "INSERT INTO survei(id_properti,nama,telepon,email,tanggal_survei,pesan) VALUES(?,?,?,?,?,?)",
            [$id, $nama, $tel, $email, $tgl, $pesan]
        );
    } catch (PDOException $x) {
        if ($x->getCode() === "23000") {
            return [
                "ok" => false,
                "kode" => 409,
                "pesan" => "Email ini sudah mengajukan survei untuk properti tersebut.",
                "errors" => [],
            ];
        }
        throw $x;
    }

    return ["ok" => true, "id" => (int) db()->lastInsertId()];
}

function hapus_foto($f)
{
    if (str_starts_with($f, "uploads/")) {
        @unlink(__DIR__ . "/../" . $f);
    }
}
