<?php
$pageTitle = 'Your everyday wellbeing';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow">YOUR WELLBEING COMPANION</span>
        <h1>Find your calm.<br><span>Live with balance.</span></h1>
        <p>Understand your stress, nurture positive habits and build a healthier daily rhythm with simple, thoughtful tools.</p>
        <div class="hero-actions">
          <a class="btn btn-primary btn-large" href="<?= $loggedIn ? 'dashboard.php' : 'register.php' ?>"><?= $loggedIn ? 'Go to Dashboard' : 'Get Started Free' ?> <span>→</span></a>
          <?php if (!$loggedIn): ?><a class="text-link" href="login.php">I already have an account</a><?php endif; ?>
        </div>
      </div>
      <div class="hero-art" aria-label="Peaceful wellbeing illustration">
        <div class="sun"></div>
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="person">
          <div class="person-head"></div><div class="person-hair"></div>
          <div class="person-body"></div><div class="person-arm left"></div><div class="person-arm right"></div>
        </div>
        <div class="floating-card card-score"><span>Weekly calm</span><strong>+24%</strong></div>
        <div class="floating-card card-mood"><span>Today</span><strong>Relaxed 😌</strong></div>
      </div>
    </div>
  </section>
  <section class="trust-strip"><div class="container"><span>One mindful moment at a time</span><span>•</span><span>Private & personal</span><span>•</span><span>Simple daily tools</span></div></section>
  <section class="section" id="about">
    <div class="container two-col">
      <div class="section-illustration"><div class="leaf leaf-one"></div><div class="leaf leaf-two"></div><div class="wellness-bowl">◡</div></div>
      <div><span class="eyebrow">ABOUT RELIEFLOOP</span><h2>A little clarity for every day</h2><p>Stress is a normal part of life, but noticing patterns and giving yourself intentional care can make a meaningful difference.</p><p>ReliefLoop helps you reflect, record your mood and practice short relaxation activities in one calm, private space.</p></div>
    </div>
  </section>
  <section class="section section-tinted" id="features">
    <div class="container"><div class="section-heading"><span class="eyebrow">TOOLS FOR WELLBEING</span><h2>Everything you need to feel more balanced</h2></div>
      <div class="feature-grid">
        <article class="feature-card"><div class="feature-icon lavender">♡</div><h3>Stress Check-in</h3><p>Complete a 10-question self-assessment and understand your current stress level.</p></article>
        <article class="feature-card"><div class="feature-icon mint">☻</div><h3>Daily Mood</h3><p>Capture how you feel and add notes to notice patterns over time.</p></article>
        <article class="feature-card"><div class="feature-icon blue">◉</div><h3>Relief Activities</h3><p>Practice breathing, meditation and gentle muscle relaxation.</p></article>
        <article class="feature-card"><div class="feature-icon peach">⌁</div><h3>Progress Insights</h3><p>Review assessment and mood history through clear, personal charts.</p></article>
      </div>
    </div>
  </section>
  <section class="section" id="tips"><div class="container"><div class="section-heading"><span class="eyebrow">EVERYDAY CARE</span><h2>Simple habits, real benefits</h2></div><div class="tips-grid"><article><span>01</span><h3>Pause & breathe</h3><p>A minute of slow breathing can help your body shift toward rest.</p></article><article><span>02</span><h3>Move gently</h3><p>Regular walking or stretching supports mood and sleep.</p></article><article><span>03</span><h3>Protect your rest</h3><p>A consistent routine gives the mind and body time to recover.</p></article></div></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
