// Header, footer, CTA dipakai bersama semua halaman publik (ditulis sekali di sini) + animasi halus
(() => {
  document.documentElement.classList.add("js");
  const NAV = [["Home", "index.php"], ["Services", "services.php"], ["How It Works", "how-it-works.php"], ["Waste Types", "waste-types.php"], ["About", "about.php"]];
  const here = location.pathname.split("/").pop() || "index.php";
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const me = (window.APP || {}).user;               // data sesi dikirim dari PHP (app_data.php)
  const go = me ? "dashboard.php" : "login.php";
  const ico = window.ico;

  const header = document.getElementById("site-header");
  header.className = "navbar";
  header.innerHTML = `
    <a href="index.php" class="brand"><span class="logo">${ico("leaf")}</span> Waste Collection</a>
    <nav id="menu" class="menu" aria-label="Menu utama">${NAV.map(([t, f]) => `<a href="${f}" class="${f === here ? "active" : ""}">${t}</a>`).join("")}</nav>
    <div class="nav-right">
      <a class="user" href="${go}">${me ? `<span class="avatar">${esc(me.name.slice(0, 2).toUpperCase())}</span> ${esc(me.name)}` : `${ico("user")} Log in`}</a>
      ${me ? `<a class="user logout" href="logout.php">Log out</a>` : ""}
      <button class="btn btn-primary open-modal">Request Pickup</button>
      <button id="burger" class="burger" aria-label="Buka menu" aria-expanded="false">${ico("menu", 24)}</button>
    </div>`;
  addEventListener("scroll", () => header.classList.toggle("scrolled", scrollY > 8), { passive: true });

  const footer = document.getElementById("site-footer");
  footer.className = "footer";
  footer.innerHTML = `<div class="container footer-grid">
    <div><a href="index.php" class="brand"><span class="logo">${ico("leaf")}</span> Waste Collection</a><p class="small">Cleaner Today, Greener Tomorrow</p>
      <div class="foot-sdg">${ico("building", 22)}<b>SDG 11<br>Sustainable Cities<br>and Communities</b></div></div>
    <div><h4>Quick Links</h4>${NAV.map(([t, f]) => `<a href="${f}">${t}</a>`).join("")}</div>
    <div><h4>Services</h4><a href="services.php">Request Pickup</a><a href="services.php">Manage Schedule</a><a href="services.php">Record Collection</a><a href="services.php">Customer Management</a><a href="services.php">Waste Type Management</a></div>
    <div><h4>Contact</h4><span>${ico("phone")} +62 811 2345 6789</span><span>${ico("mail")} info@wastecollection.com</span><span>${ico("pin")} Jakarta, Indonesia</span></div>
  </div>
  <div class="foot-bottom"><div class="container">© 2026 Waste Collection. Cleaner Today, Greener Tomorrow.</div></div>`;

  const cta = document.getElementById("cta-slot");
  if (cta) cta.innerHTML = `<section class="container"><div class="cta"><div><h3>Ready to Make Waste Collection Easier?</h3><p class="muted">Submit your waste pickup request and contribute to a cleaner community.</p></div><button class="btn btn-primary open-modal">Request Pickup ${ico("arrow")}</button></div></section>`;

  document.querySelectorAll(".open-modal").forEach(b => b.addEventListener("click", () => (location.href = go)));
  const menu = document.getElementById("menu"), burger = document.getElementById("burger");
  burger.addEventListener("click", () => { const o = menu.classList.toggle("open"); burger.setAttribute("aria-expanded", o); });

  // Animasi muncul saat di-scroll + hitung naik angka statistik (dipanggil setelah konten dirender)
  function countUp(el) {
    const end = parseFloat(el.dataset.count) || 0, dec = +el.dataset.dec || 0, suf = el.dataset.suffix || "", t0 = performance.now();
    if (matchMedia("(prefers-reduced-motion: reduce)").matches || end === 0) { el.textContent = end.toFixed(dec) + suf; return; }
    const step = t => { const p = Math.min((t - t0) / 900, 1); el.textContent = (end * (1 - Math.pow(1 - p, 3))).toFixed(dec) + suf; if (p < 1) requestAnimationFrame(step); };
    requestAnimationFrame(step);
  }
  window.initReveal = () => {
    window.hydrateIcons();
    const els = [...document.querySelectorAll(".card,.feat,.step,.member,.timeline li,.faq details,.cta,.support,.sdg,.stat,.page-hero .container > *")];
    els.forEach((e, i) => { e.classList.add("reveal"); e.style.transitionDelay = (i % 5) * 70 + "ms"; });
    if (!("IntersectionObserver" in window)) { els.forEach(e => e.classList.add("in")); document.querySelectorAll("[data-count]").forEach(countUp); return; }
    const io = new IntersectionObserver(list => list.forEach(x => {
      if (!x.isIntersecting) return;
      x.target.classList.add("in"); io.unobserve(x.target);
      const c = x.target.matches("[data-count]") ? x.target : x.target.querySelector("[data-count]");
      if (c) countUp(c);
    }), { threshold: 0.12 });
    els.forEach(e => io.observe(e));
  };
})();
