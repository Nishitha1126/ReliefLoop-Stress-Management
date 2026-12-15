<?php
require __DIR__ . '/includes/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];

$latest = $pdo->prepare('SELECT score, stress_level, test_date FROM stress_results WHERE user_id = ? ORDER BY test_date DESC, id DESC LIMIT 1');
$latest->execute([$uid]);
$latest = $latest->fetch();
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM stress_results WHERE user_id = ?');
$countStmt->execute([$uid]);
$assessmentCount = (int) $countStmt->fetchColumn();
$moodStmt = $pdo->prepare('SELECT mood, entry_date FROM mood_tracker WHERE user_id = ? ORDER BY entry_date DESC, id DESC LIMIT 5');
$moodStmt->execute([$uid]);
$moods = $moodStmt->fetchAll();
$latestMood = $moods[0]['mood'] ?? 'Not recorded';

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="dashboard-shell">
  <header class="dashboard-header"><div><p class="eyebrow">DAILY CHECK-IN</p><h1>Welcome back, <?= e($_SESSION['user_name']) ?></h1></div><a class="btn btn-primary" href="stress_test.php">Start Assessment</a></header>
  <section class="stats-grid">
    <article class="stat-card"><div class="stat-icon lavender">♡</div><div><span>Latest stress score</span><strong><?= $latest ? (int)$latest['score'] . '/30' : '—' ?></strong><small><?= $latest ? e($latest['stress_level']) . ' stress' : 'Take your first check-in' ?></small></div></article>
    <article class="stat-card"><div class="stat-icon mint">☻</div><div><span>Latest mood</span><strong class="mood-text"><?= e($latestMood) ?></strong><small><?= $moods ? date('M j', strtotime($moods[0]['entry_date'])) : 'No entry yet' ?></small></div></article>
    <article class="stat-card"><div class="stat-icon blue">◷</div><div><span>Total assessments</span><strong><?= $assessmentCount ?></strong><small>Completed check-ins</small></div></article>
  </section>
  <section class="dashboard-grid">
    <div class="panel recent-panel"><div class="panel-heading"><div><span class="eyebrow">RECENT ACTIVITY</span><h2>Your mood log</h2></div><a href="mood.php">View all</a></div>
      <?php if (!$moods): ?><div class="empty-state"><div>☻</div><h3>No moods recorded yet</h3><p>Take a moment to check in with yourself.</p><a class="btn btn-soft" href="mood.php">Add Today's Mood</a></div>
      <?php else: ?><div class="mood-timeline"><?php foreach ($moods as $mood): ?><div class="timeline-item"><div class="timeline-dot"></div><div><strong><?= e($mood['mood']) ?></strong><span><?= date('F j, Y', strtotime($mood['entry_date'])) ?></span></div></div><?php endforeach; ?></div><?php endif; ?>
    </div>
    <aside class="panel tip-panel"><span class="eyebrow">TODAY'S WELLNESS TIP</span><div class="tip-visual">~</div><h2>A 60-second reset</h2><p>Relax your shoulders, soften your jaw and take five slow breaths. Let each exhale be a little longer.</p><a class="btn btn-soft" href="activities.php">Try a Breathing Exercise</a></aside>
  </section>
  <section class="quick-section"><div class="panel-heading"><div><span class="eyebrow">QUICK ACCESS</span><h2>Continue your care</h2></div></div><div class="quick-grid">
    <a class="quick-card" href="stress_test.php"><span class="quick-icon lavender">♡</span><div><strong>Stress Assessment</strong><small>Reflect on how you've been feeling</small></div><b>→</b></a>
    <a class="quick-card" href="mood.php"><span class="quick-icon mint">☻</span><div><strong>Mood Tracker</strong><small>Record your mood for today</small></div><b>→</b></a>
    <a class="quick-card" href="activities.php"><span class="quick-icon blue">◉</span><div><strong>Relief Activities</strong><small>Practice a calming exercise</small></div><b>→</b></a>
  </div></section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
