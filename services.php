<?php
session_start();

// Each event's final day to volunteer
$eventDeadlines = [
    'environment' => '2025-03-01',
    'displaced'   => '2024-12-05',
    'tutoring'    => '2024-12-24',
];
$today = date('Y-m-d');
function eventPassed($deadline, $today) {
    return $deadline < $today;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Services — The Good Deed Organization</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header.php"; ?>

<section class="statement-band reveal">
  <div class="statement-inner">
    <span class="eyebrow">What We Do</span>
    <h1 style="font-size:clamp(2.2rem,4vw,3.4rem);">Three Ways We Show Up</h1>
    <p>Humanitarian aid, environmental care, and community support — the
      pillars of everything we do.</p>
  </div>
</section>

<div class="panel-row reveal">
  <div class="panel-photo">
    <img src="img/volunteers-filling-box-with-food-donation_23-2148733769.jpg" alt="Volunteers filling boxes with food donations">
  </div>
  <div class="panel-text">
    <span class="eyebrow">01 — Humanitarian Aid</span>
    <h3>Lebanon at War</h3>
    <p>We deliver essential resources — food, clean water, medical supplies,
      and shelter — to those affected by conflict and poverty.</p>
    <a class="learn-more" href="#event2">See the Displaced Event</a>
  </div>
</div>

<div class="panel-row reveal">
  <div class="panel-text">
    <span class="eyebrow">02 — Environmental Care</span>
    <h3>Caring for Nature</h3>
    <p>Reforestation, wildlife conservation, and reducing plastic waste
      through tree planting, habitat restoration, and clean-up drives.</p>
    <a class="learn-more" href="#event1">See the Environment Event</a>
  </div>
  <div class="panel-photo">
    <img src="img/womans-hands-gloves-planting-young-plant_1157-37107.jpg" alt="Volunteer caring for the environment">
  </div>
</div>

<div class="panel-row reveal">
  <div class="panel-photo">
    <img src="img/kids-holding-their-hands-together_23-2148210534.jpg" alt="Community members supporting each other">
  </div>
  <div class="panel-text">
    <span class="eyebrow">03 — Social Events</span>
    <h3>Caring for Society</h3>
    <p>Community-building events and initiatives to promote equality,
      well-being, and a sense of belonging for everyone.</p>
    <a class="learn-more" href="#event3">See the Tutoring Event</a>
  </div>
</div>

<section class="statement-band reveal" style="background: var(--pale-yellow); padding-bottom:40px;">
  <div class="statement-inner">
    <span class="eyebrow">Upcoming Events</span>
    <h2>Volunteer in an Event</h2>
  </div>
</section>

<div style="max-width:1000px; margin: 0 auto 90px; padding: 40px 28px 0;">

  <div id="event1" class="reveal hover-lift event-detail-card" style="background:var(--paper); border:1px solid var(--line); border-radius:18px; overflow:hidden; margin-bottom:26px; box-shadow:0 10px 30px rgba(0,45,98,0.06); display:grid;">
    <img src="img/environmentalcleaning.jpg" alt="Environmental cleaning event" style="width:100%; height:100%; object-fit:cover; display:block;">
    <div style="padding:36px;">
    <span class="eyebrow"><i class="fa-solid fa-seedling"></i>&nbsp; Environmental Care</span>
    <h3>Looking After the Environment</h3>
    <p style="color:#556; margin:14px 0;">We are leading a recycling event, where we clean the wild and collect plastic for recycling.</p>
    <p style="color:#556; margin:4px 0;"><strong>Place:</strong> La Maison de la Forest</p>
    <p style="color:#556; margin:4px 0 20px;"><strong>Date:</strong> March 1st, 2025</p>
    <?php if (eventPassed($eventDeadlines['environment'], $today)): ?>
      <span class="pill-btn" style="background:#f2f2f2; color:#8e8e8e; border:2px dashed #ccc; cursor:default;"><i class="fa-regular fa-clock"></i>&nbsp; Event deadline passed</span>
    <?php else: ?>
      <a href="environment.php" class="pill-btn pill-btn-ink">Volunteer in this Event</a>
    <?php endif; ?>
    </div>
  </div>

  <div id="event2" class="reveal hover-lift event-detail-card" style="background:var(--paper); border:1px solid var(--line); border-radius:18px; overflow:hidden; margin-bottom:26px; box-shadow:0 10px 30px rgba(0,45,98,0.06); display:grid;">
    <img src="img/food-donation-volunteers-preparing-boxes_23-2148638034.jpg" alt="Volunteers preparing food donation boxes" style="width:100%; height:100%; object-fit:cover; display:block;">
    <div style="padding:36px;">
    <span class="eyebrow"><i class="fa-solid fa-hand-holding-heart"></i>&nbsp; Humanitarian Aid</span>
    <h3>Looking After the Displaced</h3>
    <p style="color:#556; margin:14px 0;">During the hard times of war, we're leading an event of cooking, food-donating, clothes-donating, and an outdoor children's festival.</p>
    <p style="color:#556; margin:4px 0;"><strong>Place:</strong> Al-Bizri Highschool</p>
    <p style="color:#556; margin:4px 0 20px;"><strong>Date:</strong> December 5th, 2024</p>
    <?php if (eventPassed($eventDeadlines['displaced'], $today)): ?>
      <span class="pill-btn" style="background:#f2f2f2; color:#8e8e8e; border:2px dashed #ccc; cursor:default;"><i class="fa-regular fa-clock"></i>&nbsp; Event deadline passed</span>
    <?php else: ?>
      <a href="displaced.php" class="pill-btn pill-btn-ink">Volunteer in this Event</a>
    <?php endif; ?>
    </div>
  </div>

  <div id="event3" class="reveal hover-lift event-detail-card" style="background:var(--paper); border:1px solid var(--line); border-radius:18px; overflow:hidden; box-shadow:0 10px 30px rgba(0,45,98,0.06); display:grid;">
    <img src="img/virtual-classroom-study-space_23-2149178637.jpg" alt="Tutoring space for displaced children" style="width:100%; height:100%; object-fit:cover; display:block;">
    <div style="padding:36px;">
    <span class="eyebrow"><i class="fa-solid fa-book-open-reader"></i>&nbsp; Education</span>
    <h3>Tutoring Our Children</h3>
    <p style="color:#556; margin:14px 0;">Due to the war crisis keeping children from school, we're sending volunteers to tutor displaced children across Lebanon.</p>
    <p style="color:#556; margin:4px 0;"><strong>Places:</strong> All Public Schools Across Lebanon</p>
    <p style="color:#556; margin:4px 0 20px;"><strong>Date:</strong> December 1st – 24th, 2024</p>
    <?php if (eventPassed($eventDeadlines['tutoring'], $today)): ?>
      <span class="pill-btn" style="background:#f2f2f2; color:#8e8e8e; border:2px dashed #ccc; cursor:default;"><i class="fa-regular fa-clock"></i>&nbsp; Event deadline passed</span>
    <?php else: ?>
      <a href="tutoring.php" class="pill-btn pill-btn-ink">Volunteer in this Event</a>
    <?php endif; ?>
    </div>
  </div>

</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="scroll-reveal.js"></script>
<script src="script.js"></script>
</body>
</html>
