<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Waste Collection | Smarter waste pickup for sustainable communities</title>
  <meta name="description" content="Request, schedule, and track household waste pickups. Built to support SDG 11: Sustainable Cities and Communities." />
    <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header id="site-header"></header>

  <main>
    <!-- HERO -->
    <section id="home" class="container hero-grid">
      <div class="hero">
        <div class="hero-text">
          <span class="hero-badge"><i data-ico="leaf"></i> SDG 11 · Target 11.6</span>
          <small id="welcome">Welcome to Waste Collection</small>
          <h1>Smarter Waste Collection for Sustainable Communities</h1>
          <p>Manage your waste pickup requests easily and help build a cleaner, more sustainable community.</p>
          <div class="hero-actions">
            <button class="btn btn-primary open-modal">Request Waste Pickup</button>
            <a href="how-it-works.php" class="btn btn-outline">Learn More</a>
          </div>
          <div id="heroMetrics" class="hero-metrics"></div>
        </div>
        <!-- Foto: images/hero.jpg (atur di style.css bagian .hero-img) -->
        <div class="hero-img" role="img" aria-label="Skyline kota saat senja"></div>
      </div>
      <aside class="sdg">
        <div class="sdg-icon"><i data-ico="building"></i></div>
        <h3>SDG 11<br />Sustainable Cities and Communities</h3>
        <p>Building inclusive, safe, resilient and sustainable cities for all.</p>
        <img class="sdg-img" src="images/sdg.jpg" alt="" />
        <a href="about.php">Learn More →</a>
      </aside>
    </section>

    <!-- SERVICES -->
    <section id="services" class="container"><div id="serviceList" class="cards"></div></section>

    <!-- HOW IT WORKS + SUPPORT -->
    <section id="how" class="container how-grid">
      <div>
        <h2>How It Works</h2>
        <p class="muted">A simple process to make waste collection easier and more organized.</p>
        <ol id="stepList" class="steps"></ol>
      </div>
      <aside class="support">
        <h3>Supporting Sustainable Cities</h3>
        <p>This system supports sustainable communities by making waste collection more organized, efficient, and easier to monitor.</p>
        <a href="about.php" class="btn btn-outline">Learn More</a>
      </aside>
    </section>

    <!-- WHY -->
    <section class="container section">
      <div class="sec-head"><small>Why Waste Collection</small><h2>Built to make every pickup count</h2><p class="muted">Simple for residents, organized for admins, and measurable for the city.</p></div>
      <div id="benefits" class="grid4"></div>
    </section>

    <!-- IMPACT (angka dari database) -->
    <section id="impactSection" class="band"><div class="container band-grid">
        <div><h2>Our impact, measured</h2><p>Every completed pickup is recorded, so we can show how much waste is collected and how much is recycled or composted.</p></div>
        <div id="impactStats" class="stats-grid"></div>
      </div></section>

    <!-- FAQ -->
    <section class="container section">
      <div class="sec-head"><small>FAQ</small><h2>Questions, answered</h2></div>
      <div class="faq">
        <details><summary>How do I request a pickup? <i data-ico="chevron"></i></summary><p>Log in as a customer, open Request Pickup, choose a waste type and one of the available dates, add optional notes, and submit. An admin will review and approve it.</p></details>
        <details><summary>Which waste types do you collect? <i data-ico="chevron"></i></summary><p>Organic, recyclable, hazardous, general, electronic, and bulky waste. You can see the details on the Waste Types page, and admins can add more categories.</p></details>
        <details><summary>Can I add special instructions? <i data-ico="chevron"></i></summary><p>Yes. Use the notes field when you request a pickup, for example access instructions or if you need help moving items.</p></details>
        <details><summary>How do I know my waste was collected? <i data-ico="chevron"></i></summary><p>After the pickup, the admin records the weight and your request changes to Collected. You can then see it under Collection Result and Collection History.</p></details>
        <details><summary>Is my account safe? <i data-ico="chevron"></i></summary><p>Passwords are stored as secure hashes, never as plain text, and every form is protected with a security token.</p></details>
      </div>
    </section>

    <div id="cta-slot"></div>
  </main>

  <footer id="site-footer"></footer>
  <?php include 'app_data.php'; ?>
  <script src="icons.js"></script>
  <script src="layout.js"></script>
  <script src="script.js"></script>
</body>
</html>
