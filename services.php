<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" /><title>Services - Waste Collection</title>  <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /></head>
<body>
  <header id="site-header"></header>
  <main>
    <section class="page-hero has-img"><div class="container">
      <small>Our Services</small>
      <h1>Everything you need to manage waste, in one place</h1>
      <p>From scheduling a single pickup to tracking collection records across a whole neighborhood, our services keep waste management simple for customers and admins alike.</p>
    <img class="ph-img" src="images/sdg.jpg" alt="" />
    </div></section>
    <section class="container"><div id="serviceDetail" class="grid3"></div></section>
    <section class="band"><div class="container band-grid">
      <div><h2>Built for both sides of the pickup</h2><p>Customers get a simple way to ask for a pickup. Admins get the tools to schedule, collect, and record it, all in one system.</p></div>
      <div class="stats-grid">
        <div class="stat"><b>6</b><span>Core services</span></div><div class="stat"><b>24/7</b><span>Request access</span></div>
        <div class="stat"><b>100%</b><span>Digital records</span></div><div class="stat"><b>2</b><span>Roles: customer and admin</span></div>
      </div></div></section>
  </main>
  <div id="cta-slot"></div>
  <footer id="site-footer"></footer>
  <?php include 'app_data.php'; ?>
  <script src="icons.js"></script><script src="layout.js"></script><script src="script.js"></script>
</body></html>
