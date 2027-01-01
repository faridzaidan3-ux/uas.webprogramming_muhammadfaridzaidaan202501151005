<?php require "includes/auth.php";

hanya_post();
$_SESSION = [];
session_destroy();
header("Location: login.php");
