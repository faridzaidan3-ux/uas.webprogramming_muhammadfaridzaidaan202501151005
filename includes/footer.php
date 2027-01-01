<?php if ($adm || basename($_SERVER["SCRIPT_NAME"]) !== "index.php"): ?></div><?php endif; ?></main>
<footer class="dark py-5">
<div class="container row g-4 mx-auto">
<div class="col-md-6">
<p class="serif h3">LUXORA ESTATE</p>
<p>Hunian, ruko, dan lahan pilihan.</p>
</div>
<div class="col-6 col-md-3"><a href="<?= BASE ?>katalog.php">Semua properti</a><br><a href="<?= BASE ?>login.php">Login admin</a>
</div>
<div class="col-6 col-md-3">adminsalesluxura@gmail.com<br>Karawang, Indonesia</div>
</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
<script src="<?= BASE ?>assets/js/katalog.js">
</script>
<script src="<?= BASE ?>assets/js/survei.js">
</script>
</body></html>
