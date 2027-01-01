<?php
ini_set("display_errors", "0");
header("Content-Type: application/json; charset=utf-8");

function json_out($data, $code = 200, $extra = [])
{
    http_response_code($code);
    echo json_encode(["status" => "success", "data" => $data] + $extra, JSON_UNESCAPED_UNICODE);
    exit();
}

function json_error($code, $msg, $errors = [])
{
    http_response_code($code);
    echo json_encode(
        ["status" => "error", "message" => $msg, "errors" => (object) $errors],
        JSON_UNESCAPED_UNICODE
    );
    exit();
}

set_exception_handler(function ($x) {
    error_log($x);
    json_error(500, "Terjadi kesalahan pada server.");
});
require __DIR__ . "/../includes/functions.php";

function method(...$ok)
{
    $m = $_SERVER["REQUEST_METHOD"];
    if (!in_array($m, $ok, true)) {
        header("Allow: " . implode(", ", $ok));
        json_error(405, "Metode tidak diizinkan.");
    }
    return $m;
}

function wajib_token()
{
    $h = $_SERVER["HTTP_AUTHORIZATION"] ?? "";
    if ($h === "") {
        json_error(401, "Token diperlukan.");
    }
    if (!hash_equals("Bearer " . API_TOKEN, $h)) {
        json_error(403, "Token salah.");
    }
}

function body()
{
    if (!str_starts_with(strtolower($_SERVER["CONTENT_TYPE"] ?? ""), "application/json")) {
        json_error(415, "Gunakan Content-Type application/json.");
    }
    $d = json_decode(file_get_contents("php://input"), true);
    if (!is_array($d)) {
        json_error(400, "JSON tidak valid.");
    }
    return $d;
}
