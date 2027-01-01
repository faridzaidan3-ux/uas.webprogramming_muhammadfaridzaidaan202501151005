const esc = (v) =>
  String(v ?? "").replace(
    /[&<>"']/g,
    (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c],
  );
const rupiah = (n) => "Rp" + Number(n).toLocaleString("id-ID");
(() => {
  const cat = document.querySelector("#catalog"),
    f = document.querySelector("#search"),
    pages = document.querySelector("#pages");
  let timer, ctrl;
  async function muat(page = 1) {
    ctrl?.abort();
    ctrl = new AbortController();
    cat.textContent = "Memuat…";
    pages.replaceChildren();
    try {
      const r = await fetch(
          "api/properti.php?" +
            new URLSearchParams({ ...Object.fromEntries(new FormData(f)), page, per_page: 6 }),
          { signal: ctrl.signal },
        ),
        j = await r.json();
      if (!r.ok) throw Error();
      cat.innerHTML =
        j.data
          .map(
            (p) =>
              `<div class="col-md-6 col-lg-4">` +
              `<a class="prop" href="detail.php?id=${Number(p.id_properti)}">` +
              `<figure><img src="${esc(p.foto)}" alt="${esc(p.judul)}">` +
              `<figcaption>${esc(p.tipe)}</figcaption></figure>` +
              `<h3>${esc(p.judul)}</h3>` +
              `<p><i class="bi bi-geo-alt"></i> ${esc(p.lokasi)}` +
              `<span class="ms-3"><i class="bi bi-bounding-box"></i> ${esc(p.luas)} m²</span></p>` +
              `<div class="d-flex justify-content-between">` +
              `<strong>${rupiah(p.harga)}</strong>` +
              `<span class="view">View Property <i class="bi bi-arrow-up-right"></i></span>` +
              `</div></a></div>`,
          )
          .join("") || "<p>Belum ada properti yang cocok. Ubah kata kunci atau filter.</p>";
      for (let i = 1; i <= j.meta.total_pages; i++) {
        const b = document.createElement("button");
        b.className = "btn btn-line";
        b.textContent = i;
        b.disabled = i === page;
        b.onclick = () => muat(i);
        pages.append(b);
      }
    } catch (e) {
      if (e.name !== "AbortError") cat.textContent = "Katalog gagal dimuat. Muat ulang halaman.";
    }
  }
  if (cat) {
    muat();
    f.addEventListener("input", () => {
      clearTimeout(timer);
      timer = setTimeout(muat, 300);
    });
    f.addEventListener("submit", (e) => {
      e.preventDefault();
      muat();
    });
  }
  const s = document.querySelector("#stats");
  if (s)
    fetch("api/statistik.php")
      .then((r) => (r.ok ? r.json() : Promise.reject()))
      .then(({ data: d }) => {
        s.replaceChildren();
        for (const [n, l] of [
          [d.total_properti, "Properti"],
          [d.total_survei, "Permintaan survei"],
          [d.terpopuler?.judul ?? "-", "Paling diminati"],
        ]) {
          const kolom = document.createElement("div"),
            angka = document.createElement("b"),
            label = document.createElement("small");
          kolom.className = "col-md-4";
          angka.textContent = n;
          label.textContent = l;
          kolom.append(angka, label);
          s.append(kolom);
        }
      })
      .catch(() => (s.textContent = "Statistik gagal dimuat."));
})();
