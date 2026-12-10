<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" /><title>Waste Types - Waste Collection</title>  <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /></head>
<body>
  <header id="site-header"></header>
  <main>
    <section class="page-hero has-img"><div class="container">
      <small>Waste Types</small>
      <h1>Know what you're throwing out, and where it goes</h1>
      <p>Different waste needs different handling. Here's how we categorize what we collect, so pickups are sorted correctly from the start.</p>
    <img class="ph-img" src="images/support.jpg" alt="" />
    </div></section>
    <section class="container"><div id="typeCards" class="types-grid"></div></section>
    <section class="band"><div class="container band-grid">
      <div><h2>Sorting starts with you</h2><p>Selecting the right waste type when you request a pickup helps our crews handle it correctly and keeps recyclable material out of landfill.</p>
        <ul class="checks"><li><i data-ico="check"></i>Choose a waste type when requesting a pickup</li><li><i data-ico="check"></i>Keep hazardous items separate from general waste</li><li><i data-ico="check"></i>Bag or bundle recyclables before collection day</li></ul></div>
      <div class="band-card"><h3>Where it goes</h3><ul class="dest">
        <li><i data-ico="leaf"></i><div><b>Organic</b><span>Composted</span></div></li><li><i data-ico="recycle"></i><div><b>Recyclable</b><span>Sorted for reuse</span></div></li>
        <li><i data-ico="plug"></i><div><b>Electronic</b><span>Components recycled</span></div></li><li><i data-ico="alert"></i><div><b>Hazardous</b><span>Handled and disposed of safely</span></div></li></ul></div>
      </div></section>
  </main>
  <div id="cta-slot"></div>
  <footer id="site-footer"></footer>
  <?php include 'app_data.php'; ?>
  <script src="icons.js"></script><script src="layout.js"></script><script src="script.js"></script>
</body></html>
