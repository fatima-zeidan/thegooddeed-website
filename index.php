<?php
require "inc/config.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Good Deed Organization — Saida, Lebanon</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<!-- Hero -->
<section class="hero-split">
  <div class="hero-text-panel reveal">
    <div class="hero-text-card">
      <span class="eyebrow">Saida, Lebanon</span>
      <h1>Empowering Change,<br>One Good Deed<br>at a Time</h1>
      <p>The Good Deed Organization brings volunteers together to support displaced
        families, protect the environment, and keep children learning — even
        through the hardest times. Your time and generosity change lives.</p>
      <div style="display:flex; gap:14px; flex-wrap:wrap;">
        <a href="addVolunteer.php" class="pill-btn pill-btn-ink">Volunteer With Us</a>
        <a href="donate.php" class="pill-btn pill-btn-yellow">Donate</a>
      </div>
    </div>
  </div>
  <div class="hero-image-panel">
    <img src="img/close-up-people-volunteer-teamwork-putting-finger-star-shapehands-togetherstack-handsunity-teamwork-world-environment-day.jpg" alt="Volunteers joining hands together">
  </div>
</section>

<!-- Mission statement -->
<section class="statement-band reveal">
  <div class="statement-inner">
    <span class="eyebrow">Our Mission</span>
    <h2>Community and Compassion, in Action</h2>
    <p>We believe positive change happens when people show up for each other.
      Through humanitarian aid, environmental stewardship, and education, we
      support those in need, uplift marginalized communities, and nurture a
      brighter future — one good deed at a time.</p>
  </div>
</section>

<!-- Services preview panels -->
<div class="panel-row reveal">
  <div class="panel-photo">
    <img src="img/boxes.jpg" alt="Volunteers with donation boxes">
  </div>
  <div class="panel-text">
    <span class="eyebrow">Humanitarian Aid</span>
    <h3>Lebanon at War</h3>
    <p>Stand by displaced families during the hardest times — food, clothing,
      and shelter support for those who need it most.</p>
    <a class="learn-more" href="services.php">Learn More</a>
  </div>
</div>

<div class="panel-row reveal">
  <div class="panel-text">
    <span class="eyebrow">Environment</span>
    <h3>Caring for Nature</h3>
    <p>From beach clean-ups to tree planting, we protect Lebanon's natural
      landscapes for future generations.</p>
    <a class="learn-more" href="services.php">Learn More</a>
  </div>
  <div class="panel-photo">
    <img src="img/planting.jpg" alt="Volunteer planting a tree">
  </div>
</div>

<div class="panel-row reveal">
  <div class="panel-photo">
    <img src="img/elderlycare.jpg" alt="Volunteer caring for an elderly community member">
  </div>
  <div class="panel-text">
    <span class="eyebrow">Education</span>
    <h3>Caring for Our Society</h3>
    <p>Tutoring displaced children, supporting the elderly, and building a
      more compassionate community, together.</p>
    <a class="learn-more" href="services.php">Learn More</a>
  </div>
</div>

<!-- Pull quote -->
<section class="statement-band reveal" style="background: var(--pale-blue);">
  <div class="statement-inner">
    <h2 style="font-size: clamp(1.6rem, 2.6vw, 2.3rem);">"Volunteers do not necessarily have the time; they just have the heart."</h2>
    <p style="font-weight:600; color: var(--ink); margin-top:14px;">— Elizabeth Andrew</p>
  </div>
</section>

<!-- Blog + feedback teaser -->
<div class="panel-row reveal">
  <div class="panel-text">
    <span class="eyebrow">Our Blog</span>
    <h3>Stories From the Community</h3>
    <p>Share your favorite moments and stories, or explore inspiring posts
      from volunteers across Lebanon — your next adventure starts here.</p>
    <a class="learn-more" href="makeblog/viewBlog.php">Visit the Blog</a>
  </div>
  <div class="panel-photo">
    <img src="img/collage-customer-experience-concept_23-2149367126.jpg" alt="Community stories and moments">
  </div>
</div>

<!-- Final CTA -->
<section class="cta-band reveal">
  <div class="cta-inner">
    <span class="eyebrow">Be a Part of the Story</span>
    <h2>Your Support Can Change a Life</h2>
    <p>Whether through time or donation, join a community dedicated to making
      compassion a daily reality for the people of Lebanon.</p>
    <div class="cta-actions">
      <a href="addVolunteer.php" class="pill-btn pill-btn-ink">Join Our Mission</a>
      <a href="donate.php" class="pill-btn pill-btn-yellow">Donate</a>
    </div>
  </div>
</section>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>
