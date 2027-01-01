<?php require "_bootstrap.php";

method("GET");

$top = q(
    "SELECT p.judul,COUNT(s.id_survei) jumlah "
    . "FROM properti p LEFT JOIN survei s ON s.id_properti=p.id_properti "
    . "GROUP BY p.id_properti,p.judul "
    . "ORDER BY jumlah DESC,p.id_properti LIMIT 1"
)->fetch();

json_out([
    "terpopuler" => $top ?: null,
    "total_properti" => (int) q("SELECT COUNT(*) FROM properti")->fetchColumn(),
    "total_survei" => (int) q("SELECT COUNT(*) FROM survei")->fetchColumn(),
    "rata_harga" => (int) q("SELECT COALESCE(AVG(harga),0) FROM properti")->fetchColumn(),
]);
