<?php
require_once __DIR__ . "/../config/config.php";

function db()
{
    static $p;
    return $p ??= new PDO(DB_DSN, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function q($sql, $a = [])
{
    $s = db()->prepare($sql);
    foreach ($a as $k => $v) {
        $s->bindValue(is_int($k) ? $k + 1 : $k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $s->execute();
    return $s;
}
