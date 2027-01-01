<?php require "_bootstrap.php";

$m = method("GET", "POST", "PUT", "DELETE");
$ada = isset($_GET["id"]);
$id = (int) ($_GET["id"] ?? 0);

if ($m === "GET") {
    if ($ada) {
        $p = ambil_properti($id);
        $p ? json_out($p) : json_error(404, "Properti tidak ditemukan.");
    }
    $page = max(1, (int) ($_GET["page"] ?? 1));
    $per = min(50, max(1, (int) ($_GET["per_page"] ?? 6)));
    [$list, $total] = daftar_properti(
        teks($_GET, "q"),
        $per,
        ($page - 1) * $per,
        teks($_GET, "tipe"),
        teks($_GET, "lokasi")
    );
    json_out($list, 200, [
        "meta" => [
            "page" => $page,
            "per_page" => $per,
            "total" => $total,
            "total_pages" => (int) ceil($total / $per),
        ],
    ]);
}

wajib_token();
$p = null;
if ($m !== "POST" && !($p = ambil_properti($id))) {
    json_error(404, "Properti tidak ditemukan.");
}

if ($m === "DELETE") {
    q("DELETE FROM properti WHERE id_properti=?", [$id]);
    hapus_foto($p["foto"]);
    json_out(["id" => $id]);
}

[$v, $err] = validasi_properti(body());
if ($err) {
    json_error(422, "Validasi gagal.", $err);
}
$a = [$v["judul"], $v["tipe"], $v["lokasi"], $v["harga"], $v["luas"], $v["deskripsi"]];

if ($m === "POST") {
    q("INSERT INTO properti(judul,tipe,lokasi,harga,luas,deskripsi) VALUES(?,?,?,?,?,?)", $a);
    $id = (int) db()->lastInsertId();
    header("Location: " . BASE . "api/properti.php?id=$id");
    json_out(["id" => $id], 201);
}
q("UPDATE properti SET judul=?,tipe=?,lokasi=?,harga=?,luas=?,deskripsi=? WHERE id_properti=?", [
    ...$a,
    $id,
]);
json_out(ambil_properti($id));
