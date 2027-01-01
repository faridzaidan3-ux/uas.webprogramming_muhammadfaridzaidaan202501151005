const form = document.querySelector("#survey");
if (form)
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const btn = form.querySelector("button"),
      note = document.querySelector("#notice");
    btn.disabled = true;
    note.textContent = "Mengirim…";
    form.querySelectorAll(".is-invalid").forEach((x) => x.classList.remove("is-invalid"));
    try {
      const d = Object.fromEntries(new FormData(form));
      delete d.csrf;
      const r = await fetch("api/survei.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(d),
        }),
        j = await r.json();
      if (r.status === 201) {
        form.reset();
        note.className = "text-success mb-2";
        note.textContent = "Survei berhasil diajukan.";
      } else {
        note.className = "text-danger mb-2";
        note.textContent = j.message;
        for (const [k, m] of Object.entries(j.errors || {})) {
          document.querySelector("#" + k).classList.add("is-invalid");
          document.querySelector(`[data-error="${k}"]`).textContent = m;
        }
      }
    } catch {
      note.textContent = "Koneksi gagal. Coba lagi.";
    }
    btn.disabled = false;
  });
document.querySelector("input[type=file]#foto")?.addEventListener("change", (e) => {
  const f = e.target.files[0];
  if (f) document.querySelector("#preview").src = URL.createObjectURL(f);
});
