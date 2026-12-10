<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" /><title>About - Waste Collection</title>  <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /></head>
<body>
  <header id="site-header"></header>
  <main>
    <section class="page-hero has-img"><div class="container">
      <small>About Us</small>
      <h1>Making waste collection organized, one pickup at a time</h1>
      <p>Waste Collection started with a simple goal: replace paper logs and phone calls with a system that customers and admins can both rely on. Today, we help communities request, schedule, and track waste pickups digitally.</p>
    <img class="ph-img" src="images/hero.jpg" alt="" />
    </div></section>
    <section class="container sect"><div class="grid3">
      <div class="feat"><h3><i data-ico="target"></i> Our Mission</h3><p>Make waste collection simple and transparent for every household and business we serve.</p></div>
      <div class="feat"><h3><i data-ico="eye"></i> Our Vision</h3><p>Cleaner, more sustainable cities where waste is managed efficiently and responsibly.</p></div>
      <div class="feat"><h3><i data-ico="heart"></i> Our Values</h3><p>Reliability, transparency, and a genuine commitment to the communities we operate in.</p></div>
    </div></section>
    <section id="impactAbout" class="container sect"><h2>Our impact so far</h2><p class="muted">Based on the pickups recorded in our system.</p><div id="liveStats" class="stats-grid light" style="margin-top:14px"></div></section>
    <section class="band"><div class="container band-grid">
      <div><h2>Supporting SDG 11: Sustainable Cities and Communities</h2><p>We focus on Target 11.6: reducing the environmental impact of cities, including through waste management. Every pickup we record helps show how much waste is collected and how much is recycled.</p></div>
      <div class="band-card"><i data-ico="target"></i><h3>Target 11.6</h3><p>Reduce the adverse environmental impact of cities, with special attention to municipal waste management.</p></div>
      </div></section>
    <section class="container sect"><h2 class="center">The team behind it</h2><p class="muted center">A small, focused team working on the product and the operations that keep pickups running.</p><div id="team" class="team"></div></section>
  </main>
  <div id="cta-slot"></div>
  <footer id="site-footer"></footer>
  <?php include 'app_data.php'; ?>
  <script src="icons.js"></script><script src="layout.js"></script><script src="script.js"></script>
</body></html>
