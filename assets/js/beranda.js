// Mengisi index.html dengan data database lewat REST API. esc() dan rupiah() ada di katalog.js
(async () => {
  const el = (id) => document.getElementById(id);
  const kartu = (p, col) =>
    `<div class="${col}">` +
    `<a class="prop" href="detail.php?id=${Number(p.id_properti)}">` +
    `<figure><img src="${esc(p.foto)}" alt="${esc(p.judul)}">` +
    `<figcaption>${esc(p.tipe)}</figcaption></figure>` +
    `<h3>${esc(p.judul)}</h3>` +
    `<p><i class="bi bi-geo-alt"></i> ${esc(p.lokasi)}` +
    `<span class="ms-3"><i class="bi bi-bounding-box"></i> ${esc(p.luas)} m²</span></p>` +
    `<div class="d-flex justify-content-between">` +
    `<strong>${rupiah(p.harga)}</strong>` +
    `<span class="view">View Property <i class="bi bi-arrow-up-right"></i></span>` +
    `</div></a></div>`;
  try {
    const semua = [];
    let page = 1,
      total = 1;
    do {
      const r = await fetch(`api/properti.php?per_page=50&page=${page}`);
      if (!r.ok) throw Error();
      const j = await r.json();
      semua.push(...j.data);
      total = j.meta.total_pages;
    } while (++page <= total);
    el("featured").innerHTML =
      semua
        .slice(0, 3)
        .map((p) => kartu(p, "col-md-6 col-lg-4"))
        .join("") || "<p>Belum ada properti.</p>";
    el("exclusive").innerHTML = [...semua]
      .sort((a, b) => b.harga - a.harga)
      .slice(0, 2)
      .map((p) => kartu(p, "col-lg-6"))
      .join("");
    const hitung = (k) =>
      Object.entries(
        semua.reduce((h, p) => ((h[p[k]] = (h[p[k]] || 0) + 1), h), Object.create(null)),
      ).sort((a, b) => b[1] - a[1]);
    for (const k of ["lokasi", "tipe"]) for (const [n] of hitung(k)) el(k).add(new Option(n, n));
    el("types").innerHTML = hitung("tipe")
      .map(
        ([n, j]) =>
          `<a class="row-link" href="katalog.php?tipe=${encodeURIComponent(n)}"><span>${esc(n)}</span><small>${j} properti <i class="bi bi-arrow-right"></i></small></a>`,
      )
      .join("");
    el("locations").innerHTML = hitung("lokasi")
      .map(
        ([n, j]) =>
          `<a class="btn btn-line" href="katalog.php?lokasi=${encodeURIComponent(n)}">${esc(n)} (${j})</a>`,
      )
      .join("");
  } catch {
    el("featured").textContent =
      "Data gagal dimuat. Pastikan Apache dan MySQL menyala, lalu buka lewat http://localhost/properti/";
  }
})();
