// Data konten halaman publik + render ke halaman (hanya mengisi elemen yang ada di halaman tsb)
const fill = (id, html) => { const el = document.getElementById(id); if (el) el.innerHTML = html; };
const I = (n, s) => window.ico(n, s);

const services = [
  { i: "users", title: "Manage Customer", desc: "Manage and organize customer information." },
  { i: "trash", title: "Manage Waste Types", desc: "Manage different types of waste collected by the company." },
  { i: "truck", title: "Request Waste Pickup", desc: "Customers can request waste collection easily." },
  { i: "calendar", title: "Manage Pickup Schedule", desc: "Admin can organize and manage pickup schedules." },
  { i: "clipboard", title: "Record Waste Collection", desc: "Record the collected waste and its weight." },
];
const detail = [
  { i: "truck", title: "Request Pickup", desc: "Customers submit a pickup request in a few taps, choosing waste type and preferred date.", points: ["Simple request form", "Status updates", "Pickup history saved"] },
  { i: "calendar", title: "Manage Schedule", desc: "Admins review incoming requests and organize pickup dates for collection.", points: ["Approve or reject requests", "Available date list", "Schedule per area"] },
  { i: "clipboard", title: "Record Collection", desc: "Once waste is collected, admins log what was picked up and its weight.", points: ["Weight logging per pickup", "Automatic history", "Linked to the customer"] },
  { i: "users", title: "Customer Management", desc: "Keep customer details, addresses, and areas organized in a single directory.", points: ["Customer list", "Saved addresses", "Area (kelurahan/RW)"] },
  { i: "trash", title: "Waste Type Management", desc: "Define the categories of waste your service accepts and mark which can be recycled.", points: ["Custom waste categories", "Recyclable flag", "Handling guidelines"] },
  { i: "chart", title: "Reporting & Insights", desc: "See how much waste is collected, by type and by area, and how much is recycled.", points: ["Total weight collected", "Recycling share", "Exportable CSV report"] },
];
const steps = [
  { i: "send", title: "Request Pickup", desc: "The customer logs in, selects a waste type and a pickup date, and submits the request.", who: "Customer action" },
  { i: "calendar", title: "Schedule Pickup", desc: "An admin reviews the incoming request and approves it for the chosen date.", who: "Admin action" },
  { i: "truck", title: "Waste Collection", desc: "On the scheduled day, the collection team picks up the waste at the customer's location.", who: "Collection team" },
  { i: "scale", title: "Record Collection", desc: "The admin logs the collected waste type and total weight into the customer's record.", who: "Admin action" },
  { i: "chart", title: "Track Data", desc: "Collection history and totals become visible in the dashboard, so progress can be monitored.", who: "Everyone" },
];
const types = [
  { i: "leaf", name: "Organic Waste", c: "g", desc: "Food scraps, garden trimmings, and other biodegradable material collected for composting.", tags: ["Compostable", "Weekly pickup"] },
  { i: "recycle", name: "Recyclable Waste", c: "b", desc: "Paper, cardboard, glass, plastic, and metal that can be sorted and processed for reuse.", tags: ["Sortable", "Bi-weekly pickup"] },
  { i: "alert", name: "Hazardous Waste", c: "r", desc: "Batteries, chemicals, and other materials that require special handling and safe disposal.", tags: ["Special handling", "By request"] },
  { i: "trash", name: "General Waste", c: "n", desc: "Everyday household waste that doesn't fall into another category, sent for standard disposal.", tags: ["Residual", "Weekly pickup"] },
  { i: "plug", name: "Electronic Waste", c: "o", desc: "Old devices, cables, and appliances collected separately for proper recycling of components.", tags: ["E-waste", "By request"] },
  { i: "sofa", name: "Bulky Waste", c: "p", desc: "Furniture, large appliances, and oversized items that need a scheduled, dedicated pickup.", tags: ["Oversized", "By request"] },
];
const benefits = [
  { i: "send", title: "Easy requests", desc: "Choose a waste type and an available date in under a minute." },
  { i: "clock", title: "Clear status", desc: "Follow every request from Pending to Approved to Collected." },
  { i: "recycle", title: "Smart sorting", desc: "Recyclable and compostable waste is tracked separately." },
  { i: "chart", title: "Transparent records", desc: "Weights and history are saved and reported by waste type and area." },
];
const team = [
  { name: "Bryant Miroslavy Limoel", photo: "images/bryant.jpg" },
  { name: "Celsea Lorencia", photo: "images/celsea.jpg" },
  { name: "Poretto Aurelia Chandra", photo: "images/poretto.jpg" },
];

fill("serviceList", services.map(s => `<a class="card" href="services.php"><div class="icon">${I(s.i)}</div><h4>${s.title}</h4><p>${s.desc}</p><span class="more">${I("arrow")}</span></a>`).join(""));
fill("serviceDetail", detail.map(s => `<article class="feat"><div class="icon">${I(s.i)}</div><h3>${s.title}</h3><p>${s.desc}</p><ul class="checks">${s.points.map(p => `<li>${I("check")}${p}</li>`).join("")}</ul></article>`).join(""));
fill("stepList", steps.map((s, i) => `<li class="step"><small>0${i + 1}</small><div class="icon">${I(s.i)}</div><b>${s.title}</b><span>${s.desc}</span></li>`).join(""));
fill("timeline", steps.map((s, i) => `<li><small>Step 0${i + 1}</small><h3><span class="tl-ico">${I(s.i)}</span>${s.title}</h3><p>${s.desc}</p><span class="tag g">${s.who}</span></li>`).join(""));
fill("typeCards", types.map(t => `<article class="feat"><div class="icon t-${t.c}">${I(t.i)}</div><h3>${t.name}</h3><p>${t.desc}</p><div>${t.tags.map(x => `<span class="tag ${t.c}">${x}</span>`).join(" ")}</div></article>`).join(""));
fill("benefits", benefits.map(b => `<article class="feat"><div class="icon">${I(b.i)}</div><h3>${b.title}</h3><p>${b.desc}</p></article>`).join(""));
fill("team", team.map(m => `<figure class="member"><img src="${m.photo}" alt="Foto ${m.name}" loading="lazy" /><figcaption>${m.name}</figcaption></figure>`).join(""));

// Statistik nyata dari database (dikirim PHP lewat window.APP)
const S = (window.APP || {}).stats || {};
const pct = S.kg > 0 ? Math.round((S.recycled / S.kg) * 100) : null;
const num = (v, label, dec = 0, suf = "") => `<div class="stat"><b data-count="${v}" data-dec="${dec}" data-suffix="${suf}">0${suf}</b><span>${label}</span></div>`;
const statHTML = [num(S.pickups || 0, "Pickups completed"), num(S.customers || 0, "Registered customers"), num(S.kg || 0, "Waste collected", 1, " kg"),
  pct === null ? `<div class="stat"><b>-</b><span>Recycled or composted</span></div>` : num(pct, "Recycled or composted", 0, "%")].join("");
fill("liveStats", statHTML);
fill("impactStats", statHTML);
fill("heroMetrics", [[S.pickups || 0, "pickups completed"], [Number(S.kg || 0).toFixed(1) + " kg", "waste collected"], [pct === null ? "-" : pct + "%", "recycled"]].map(m => `<div><b>${m[0]}</b><span>${m[1]}</span></div>`).join(""));
if (!(S.pickups > 0)) ["impactSection", "impactAbout", "heroMetrics"].forEach(id => document.getElementById(id)?.remove());
window.initReveal();
