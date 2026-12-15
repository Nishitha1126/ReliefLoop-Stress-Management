<?php
require __DIR__ . '/includes/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];

$assessments = $pdo->prepare('SELECT score, stress_level, test_date FROM stress_results WHERE user_id = ? ORDER BY test_date ASC, id ASC');
$assessments->execute([$uid]);
$assessmentRows = $assessments->fetchAll();
$moods = $pdo->prepare('SELECT mood, entry_date FROM mood_tracker WHERE user_id = ? ORDER BY entry_date DESC, id DESC');
$moods->execute([$uid]);
$moodRows = $moods->fetchAll();
$latest = !empty($assessmentRows) ? $assessmentRows[count($assessmentRows)-1] : null;
$labels = array_map(fn($row) => date('M j', strtotime($row['test_date'])), $assessmentRows);
$scores = array_map(fn($row) => (int) $row['score'], $assessmentRows);
$moodCounts = array_count_values(array_map(fn($row) => $row['mood'], $moodRows));

$pageTitle = 'My Progress';
require __DIR__ . '/includes/header.php';
?>
<div class="page-shell progress-shell">
  <header class="page-header"><div><p class="eyebrow">YOUR JOURNEY</p><h1>My Progress</h1></div></header>
  <section class="progress-stats">
    <article class="stat-card"><div class="stat-icon lavender">◷</div><div><span>Total assessments</span><strong><?= count($assessmentRows) ?></strong></div></article>
    <article class="stat-card"><div class="stat-icon mint">♡</div><div><span>Latest result</span><strong><?= $latest ? (int)$latest['score'] . '/30' : '—' ?></strong><small><?= $latest ? e($latest['stress_level']) . ' stress' : 'No result yet' ?></small></div></article>
    <article class="stat-card"><div class="stat-icon blue">☻</div><div><span>Mood entries</span><strong><?= count($moodRows) ?></strong></div></article>
  </section>
  <?php if (!$assessmentRows): ?><div class="alert alert-info">You have not completed an assessment yet. <a href="stress_test.php"><strong>Take your first check-in</strong></a>.</div><?php endif; ?>
  <section class="charts-grid">
    <article class="panel chart-card"><div class="panel-heading"><div><span class="eyebrow">ASSESSMENTS</span><h2>Stress over time</h2></div></div><canvas id="stressChart"></canvas></article>
    <article class="panel chart-card"><div class="panel-heading"><div><span class="eyebrow">MOODS</span><h2>Mood distribution</h2></div></div><?php if (!$moodRows): ?><div class="chart-empty">No mood entries yet</div><?php else: ?><canvas id="moodChart"></canvas><?php endif; ?></article>
  </section>
  <section class="panel records-panel"><div class="panel-heading"><div><span class="eyebrow">ASSESSMENT HISTORY</span><h2>Previous results</h2></div></div>
    <?php if (!$assessmentRows): ?><div class="empty-state"><h3>No assessments recorded</h3><p>Complete the stress assessment to see trends here.</p></div>
    <?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Score</th><th>Category</th></tr></thead><tbody><?php foreach (array_reverse($assessmentRows) as $row): ?><tr><td><?= date('F j, Y', strtotime($row['test_date'])) ?></td><td><strong><?= (int)$row['score'] ?>/30</strong></td><td><span class="level-pill <?= strtolower(e($row['stress_level'])) ?>"><?= e($row['stress_level']) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
window.reliefLoopProgress = {
  labels: <?= json_encode($labels) ?>,
  scores: <?= json_encode($scores) ?>,
  moods: <?= json_encode(array_values($moodCounts)) ?>,
  moodLabels: <?= json_encode(array_keys($moodCounts)) ?>
};
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
