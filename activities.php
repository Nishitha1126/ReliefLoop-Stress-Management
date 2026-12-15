<?php
require __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'Relief Activities';
require __DIR__ . '/includes/header.php';
?>
<div class="page-shell activities-shell">
  <header class="page-header"><div><p class="eyebrow">RELAX & RESET</p><h1>Stress relief activities</h1></div></header>
  <section class="breathing-panel">
    <div class="breathing-copy"><span class="eyebrow">GUIDED BREATHING</span><h2>Take a mindful minute</h2><p>Follow the circle: breathe in slowly, hold gently, and breathe out. Repeat for five minutes.</p><div class="breathing-controls"><button class="btn btn-primary" id="breathStart" type="button">Start</button><button class="btn btn-ghost" id="breathPause" type="button">Pause</button><button class="btn btn-ghost" id="breathReset" type="button">Reset</button></div></div>
    <div class="breathing-stage"><div class="breath-circle" id="breathCircle"><span id="breathPhase">Ready</span></div><div class="breath-time" id="breathTimer">5:00</div><p id="breathInstruction">Press start when you're comfortable</p></div>
  </section>
  <section class="activity-grid">
    <article class="activity-card"><div class="activity-icon lavender">◌</div><h3>Gentle meditation</h3><p>Close your eyes, notice your breath and let thoughts pass without judging them. Begin with two quiet minutes.</p></article>
    <article class="activity-card"><div class="activity-icon mint">〰</div><h3>Muscle relaxation</h3><p>Tense each muscle group for five seconds, then release for ten. Move from feet to shoulders.</p></article>
    <article class="activity-card"><div class="activity-icon blue">☀</div><h3>Healthy lifestyle</h3><p>Hydrate, eat regular nourishing meals and add gentle movement to your day.</p></article>
    <article class="activity-card"><div class="activity-icon peach">☾</div><h3>Sleep improvement</h3><p>Keep a consistent bedtime, dim screens and create a quiet wind-down routine.</p></article>
  </section>
  <section class="daily-suggestion"><span>✦</span><div><strong>Today's gentle suggestion</strong><p>Step outside or look toward natural light for a few minutes, even if it is just from a window.</p></div></section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
