<?php
require "includes/auth.php";

if (!empty($_SESSION["admin"])) {
    header("Location: admin/dashboard.php");
    exit();
}

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
    $u = q("SELECT * FROM admin WHERE username=?", [teks($_POST, "username")])->fetch();

    if ($u && password_verify((string) ($_POST["password"] ?? ""), $u["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["admin"] = $u["id_admin"];
        header("Location: admin/dashboard.php");
        exit();
    }

    $err = "Username atau password salah.";
}

$title = "Login admin";
require "includes/header.php";
?>

<div class="card p-4 mx-auto shadow-sm" style="max-width:400px">
    <h1 class="h3">Login admin</h1>
    <p class="text-danger"><?= e($err) ?></p>

    <form method="post">
        <?= csrf() ?>
        <input class="form-control mb-3" name="username" placeholder="Username" aria-label="Username" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password"
            aria-label="Password" required>
        <button class="btn btn-gold w-100">Masuk</button>
    </form>
</div>

<?php require "includes/footer.php";
