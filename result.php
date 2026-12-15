<?php
require __DIR__ . '/includes/auth.php';
require_login();
$result = $_SESSION['assessment_result'] ?? null;
unset($_SESSION['assessment_result']);
if (!$result) redirect('stress_test.php');
$score = (int) $result['score'];
[$level, $explanation] = classify_stress($score);
$pageTitle = 'Your Result';
require __DIR__ . '/includes/header.php';
$categoryClass = strtolower($level);
?>
<div class="page-shell result-shell">
  <section class="result-card <?= $categoryClass ?>">
    <div class="result-icon"><?= $level === 'Low' ? '✓' : ($level === 'Moderate' ? '!' : '♡') ?></div>
    <p class="eyebrow">ASSESSMENT COMPLETE</p>
    <h1>Your Stress Result</h1>
    <div class="score-ring"><strong><?= $score ?></strong><span>out of 30</span></div>
    <div class="level-badge"><?= e(strtoupper($level)) ?> STRESS</div>
    <p class="result-explanation"><?= e($explanation) ?></p>
    <div class="result-actions"><a class="btn btn-primary" href="stress_test.php">Retake Assessment</a><a class="btn btn-ghost" href="dashboard.php">Go to Dashboard</a></div>
  </section>
  <aside class="result-note"><h3>General wellness suggestions</h3><ul><li>Take short breaks throughout demanding tasks.</li><li>Practice the five-minute breathing exercise.</li><li>Keep a regular sleep and movement routine.</li><li>Reach out to someone you trust when stress feels difficult.</li></ul><p><strong>Remember:</strong> this is an educational self-assessment, not a clinical diagnosis. It does not diagnose or treat a medical or mental health condition.</p></aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
