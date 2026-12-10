<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1" /><title>How It Works - Waste Collection</title>  <meta name="theme-color" content="#1f6b4a" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%231f6b4a'/%3E%3Cpath d='M7 17c0-5 3-8 10-9-1 6-4 9-10 9z' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" /></head>
<body>
  <header id="site-header"></header>
  <main>
    <section class="page-hero has-img"><div class="container">
      <small>How It Works</small>
      <h1>From request to record, in five clear steps</h1>
      <p>Here's what happens after a pickup request is submitted, for both the customer waiting on a pickup and the admin coordinating it.</p>
    <img class="ph-img" src="images/hero.jpg" alt="" />
    </div></section>
    <section class="container sect"><ol id="timeline" class="timeline"></ol></section>
    <section class="page-hero"><div class="container">
      <h2 class="center">Two roles, one smooth process</h2>
      <div class="roles" style="margin-top:16px">
        <div class="feat"><h3>As a Customer</h3><ul class="checks"><li><i data-ico="check"></i>Log in and submit a pickup request</li><li><i data-ico="check"></i>Choose waste type and an available date</li><li><i data-ico="check"></i>Track the status of your request</li><li><i data-ico="check"></i>View collection results and history</li></ul></div>
        <div class="feat"><h3>As an Admin</h3><ul class="checks"><li><i data-ico="check"></i>Review and approve incoming requests</li><li><i data-ico="check"></i>Manage pickup schedules</li><li><i data-ico="check"></i>Record collected waste type and weight</li><li><i data-ico="check"></i>Monitor data and generate reports</li></ul></div>
      </div>
    </div></section>
  </main>
  <div id="cta-slot"></div>
  <footer id="site-footer"></footer>
  <?php include 'app_data.php'; ?>
  <script src="icons.js"></script><script src="layout.js"></script><script src="script.js"></script>
</body></html>
