<?php require "_bootstrap.php";

if (method("GET", "POST") === "GET") {
    wajib_token();
    json_out(q("SELECT * FROM survei ORDER BY id_survei DESC")->fetchAll());
}

$h = proses_survei(body());
if (!$h["ok"]) {
    json_error($h["kode"], $h["pesan"], $h["errors"]);
}

json_out(["id" => $h["id"]], 201);
