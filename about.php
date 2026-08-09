<?php
require "inc/config.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us — The Good Deed Organization</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="hero-split reverse">
  <div class="hero-image-panel">
    <img src="img/close-up-happy-people-working-together_23-2149181984.jpg" alt="Our team working together">
  </div>
  <div class="hero-text-panel">
    <div class="hero-text-card reveal">
      <span class="eyebrow">About Us</span>
      <h1>Get to Know Us</h1>
      <p>At The Good Deed Organization – TGDO, we believe in the power of
        community and compassion. We bring together people passionate about
        helping others, supporting those in need, uplifting marginalized
        communities, and protecting the environment we all share.</p>
      <a href="addVolunteer.php" class="pill-btn pill-btn-ink">Become a Part of Our Family</a>
    </div>
  </div>
</section>

<section class="statement-band reveal">
  <div class="statement-inner">
    <span class="eyebrow">Our Story</span>
    <h2>One Good Deed at a Time</h2>
    <p>Our dedicated team works tirelessly to foster a spirit of generosity
      and service, encouraging everyone to contribute their time and
      talents. Together, we strive to make a meaningful impact — empowering
      lives and nurturing a brighter future for all. Join us in our journey
      of kindness and compassion, as we make the world a better place,
      one good deed at a time.</p>
  </div>
</section>

<div style="max-width:1240px; margin: 80px auto 20px; padding: 0 28px;" class="reveal">
  <span class="eyebrow">Where We've Been</span>
  <h2 style="margin-bottom: 40px;">Previous Events</h2>

  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
    <?php
    $events = [
      ["Cleaning Tyre Beach", "Tyre Beach", "June 21, 2023", "img/people-cleaning-garbage-from-nature_23-2149121334.jpg"],
      ["Activities with the Elderly", "Dar Al Riaa, Khaldeh", "November 21, 2024", "img/elderlycare.jpg"],
      ["Cooking for the Displaced", "Al-Bizri School, Saida", "November 21, 2024", "img/cooking.jpg"],
      ["Kids Festival", "Jounieh", "May 21, 2022", "img/kids-holding-their-hands-together_23-2148210534.jpg"],
      ["Visiting Kids Hospital", "Saint George Hospital, Beirut", "October 1, 2024", "img/young-sick-girl-staying-hospital_53876-47136.jpg"],
      ["Planting the Hills", "Al Chouf Cedar", "July 4, 2022", "img/planting.jpg"],
    ];
    foreach ($events as $i => $ev) {
      $delayClass = "reveal-delay-" . (($i % 3) + 1);
      echo '<div class="reveal ' . $delayClass . ' hover-lift" style="background:var(--paper); border-radius:16px; overflow:hidden; box-shadow:0 10px 26px rgba(0,45,98,0.08);">
              <img src="' . htmlspecialchars($ev[3]) . '" alt="' . htmlspecialchars($ev[0]) . '" style="width:100%;height:180px;object-fit:cover;display:block;">
              <div style="padding:20px 22px;">
                <h3 style="font-size:19px; margin-bottom:8px;">' . htmlspecialchars($ev[0]) . '</h3>
                <p style="color:#556; font-size:14px; margin:2px 0;">' . htmlspecialchars($ev[1]) . '</p>
                <p style="color:#556; font-size:14px;">' . htmlspecialchars($ev[2]) . '</p>
              </div>
            </div>';
    }
    ?>
  </div>
</div>

<section class="cta-band reveal" style="margin-top:90px;">
  <div class="cta-inner">
    <span class="eyebrow">Join Us</span>
    <h2>Ready to Make a Difference?</h2>
    <p>Every volunteer, every donation, every shared story brings us closer
      to a more compassionate Lebanon.</p>
    <div class="cta-actions">
      <a href="addVolunteer.php" class="pill-btn pill-btn-ink">Volunteer With Us</a>
      <a href="donate.php" class="pill-btn pill-btn-yellow">Donate</a>
    </div>
  </div>
</section>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>
