<?php $adm = str_contains($_SERVER["SCRIPT_NAME"], "/admin/"); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title) ?> | LUXORA ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link href="<?= BASE ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= $adm ? "admin" : "" ?>">

<nav class="navbar navbar-expand-lg lux-nav sticky-top">
    <div class="container">
        <a class="navbar-brand serif" href="<?= BASE ?>index.php">LUXORA <span>ESTATE</span></a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <?php if ($adm): ?>

                    <?php foreach (
                        [
                            "dashboard" => ["speedometer2", "Dashboard"],
                            "properti" => ["buildings", "Properti"],
                            "survei" => ["calendar-check", "Survei"],
                        ] as $f => [$i, $l]
                    ): ?>
                        <a class="nav-link" href="<?= BASE ?>admin/<?= $f ?>.php">
                            <i class="bi bi-<?= $i ?>"></i> <?= $l ?></a>
                    <?php endforeach; ?>

                    <form method="post" action="<?= BASE ?>logout.php">
                        <?= csrf() ?>
                        <button class="btn btn-line btn-sm">Keluar</button>
                    </form>

                <?php else: ?>

                    <a class="nav-link" href="<?= BASE ?>index.php">Beranda</a>
                    <a class="nav-link" href="<?= BASE ?>katalog.php">Properti</a>
                    <a class="nav-link" href="<?= BASE ?>index.php#kontak">Kontak</a>
                    <a class="btn btn-line btn-sm" href="<?= BASE ?>login.php">
                        <i class="bi bi-person"></i> Admin</a>

                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
<?php if ($adm || basename($_SERVER["SCRIPT_NAME"]) !== "index.php"): ?>
    <div class="container py-5">
<?php endif; ?>

<?php if (!empty($_SESSION["flash"])): ?>
    <div class="alert alert-success"><?= e($_SESSION["flash"]) ?></div>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
