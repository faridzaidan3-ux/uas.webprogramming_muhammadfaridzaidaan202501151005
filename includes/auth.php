<?php
require_once __DIR__ . "/functions.php";

set_exception_handler(function ($x) {
    error_log($x);
    http_response_code(500);
    exit("Terjadi kesalahan pada server. Coba lagi nanti.");
});

session_start();
$_SESSION["csrf"] ??= bin2hex(random_bytes(32));

function csrf()
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">';
}

function csrf_check()
{
    if (!is_string($_POST["csrf"] ?? null) || !hash_equals($_SESSION["csrf"], $_POST["csrf"])) {
        http_response_code(419);
        exit("Token formulir tidak valid. Muat ulang halaman.");
    }
}

function require_login()
{
    if (empty($_SESSION["admin"])) {
        header("Location: " . BASE . "login.php");
        exit();
    }
}

function hanya_post()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Allow: POST");
        exit("Metode tidak diizinkan.");
    }
    csrf_check();
}

function flash($m)
{
    $_SESSION["flash"] = $m;
}
