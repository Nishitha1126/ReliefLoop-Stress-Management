<?php
require __DIR__ . '/includes/auth.php';
require_login();

$questions = [
  'I find it difficult to relax.',
  'I feel overwhelmed by my responsibilities.',
  'I feel tense or on edge.',
  'I have trouble concentrating.',
  'I worry about things outside my control.',
  'I feel irritable or impatient.',
  'My sleep is affected by stress.',
  'I feel tired even after resting.',
  'I feel pressure to keep up.',
  'I have little time for activities I enjoy.'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) flash('error', 'Your session has expired. Please try again.');
  else {
    $score = 0;
    $valid = true;
    for ($i = 1; $i <= 10; $i++) {
      $value = filter_input(INPUT_POST, 'q' . $i, FILTER_VALIDATE_INT);
      if ($value === false || $value === null || $value < 0 || $value > 3) { $valid = false; break; }
      $score += $value;
    }
    if ($valid) {
      [$level] = classify_stress($score);
      $stmt = $pdo->prepare('INSERT INTO stress_results (user_id, score, stress_level) VALUES (?, ?, ?)');
      $stmt->execute([(int)$_SESSION['user_id'], $score, $level]);
      $_SESSION['assessment_result'] = ['score' => $score, 'level' => $level];
      redirect('result.php');
    } else {
      flash('error', 'Please answer all 10 questions.');
    }
  }
}
$pageTitle = 'Stress Assessment';
require __DIR__ . '/includes/header.php';
$error = flash('error');
?>
<div class="page-shell assessment-shell">
  <header class="page-header"><div><p class="eyebrow">WELLBEING CHECK-IN</p><h1>Stress Assessment</h1></div><span class="assessment-count">10 questions</span></header>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <div class="assessment-intro"><strong>Over the past two weeks, how often have you experienced each statement?</strong><p>This educational self-assessment is not a clinically validated test or medical diagnosis.</p></div>
  <form method="post" id="assessmentForm">
    <?= csrf_field() ?>
    <div class="progress-track"><div id="assessmentProgress"></div></div>
    <?php foreach ($questions as $index => $question): $number = $index + 1; ?>
      <fieldset class="question-card" data-question>
        <legend><span><?= $number ?></span><?= e($question) ?></legend>
        <div class="answer-grid">
          <?php foreach ([['Never',0],['Sometimes',1],['Often',2],['Always',3]] as $option): ?>
            <label class="answer-option"><input type="radio" name="q<?= $number ?>" value="<?= $option[1] ?>" required><span><?= $option[0] ?></span></label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    <?php endforeach; ?>
    <div class="form-actions"><a class="btn btn-ghost" href="dashboard.php">Cancel</a><button class="btn btn-primary" type="submit">View My Result</button></div>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
