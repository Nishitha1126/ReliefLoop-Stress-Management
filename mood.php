<?php
require __DIR__ . '/includes/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];
$success = flash('success');
$error = flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) $error = 'Your session has expired. Please try again.';
  else {
    $mood = trim((string) ($_POST['mood'] ?? ''));
    $notes = trim((string) ($_POST['notes'] ?? ''));
    $entryDate = trim((string) ($_POST['entry_date'] ?? ''));
    $allowed = ['Happy','Sad','Anxious','Stressed','Relaxed','Tired'];
    $dateValid = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $entryDate);
    if (!in_array($mood, $allowed, true) || !$dateValid) $error = 'Please select a mood and valid date.';
    else {
      $stmt = $pdo->prepare('INSERT INTO mood_tracker (user_id, mood, notes, entry_date) VALUES (?, ?, ?, ?)');
      $stmt->execute([$uid, $mood, $notes !== '' ? $notes : null, $entryDate]);
      flash('success', 'Your mood entry has been saved.');
      redirect('mood.php');
    }
  }
}
$stmt = $pdo->prepare('SELECT id, mood, notes, entry_date FROM mood_tracker WHERE user_id = ? ORDER BY entry_date DESC, id DESC');
$stmt->execute([$uid]);
$entries = $stmt->fetchAll();
$pageTitle = 'Mood Tracker';
require __DIR__ . '/includes/header.php';
$moodIcons = ['Happy'=>'😊','Sad'=>'😔','Anxious'=>'😟','Stressed'=>'😣','Relaxed'=>'😌','Tired'=>'😴'];
?>
<div class="page-shell mood-shell">
  <header class="page-header"><div><p class="eyebrow">DAILY CHECK-IN</p><h1>How are you feeling?</h1></div></header>
  <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <div class="mood-layout">
    <form method="post" class="panel mood-form">
      <?= csrf_field() ?>
      <h2>Select your mood</h2>
      <div class="mood-options">
        <?php foreach ($moodIcons as $name => $icon): ?>
          <label class="mood-option"><input type="radio" name="mood" value="<?= $name ?>" required><span class="mood-face"><?= $icon ?></span><strong><?= $name ?></strong></label>
        <?php endforeach; ?>
      </div>
      <label class="field-label">Date<input type="date" name="entry_date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required></label>
      <label class="field-label">A few notes <small>(optional)</small><textarea name="notes" maxlength="1000" rows="4" placeholder="What is on your mind today?"></textarea></label>
      <button class="btn btn-primary btn-full" type="submit">Save Mood Entry</button>
    </form>
    <section class="panel history-panel"><div class="panel-heading"><div><span class="eyebrow">MOOD HISTORY</span><h2>Previous entries</h2></div></div>
      <?php if (!$entries): ?><div class="empty-state"><div>☻</div><h3>No entries yet</h3><p>Your saved moods will appear here.</p></div>
      <?php else: ?><div class="history-list"><?php foreach ($entries as $entry): ?><article class="history-item"><div class="history-face"><?= $moodIcons[$entry['mood']] ?? '☻' ?></div><div class="history-content"><div><strong><?= e($entry['mood']) ?></strong><span><?= date('M j, Y', strtotime($entry['entry_date'])) ?></span></div><?php if ($entry['notes']): ?><p><?= e($entry['notes']) ?></p><?php endif; ?></div><div class="history-actions"><a href="edit_mood.php?id=<?= (int)$entry['id'] ?>" aria-label="Edit mood">✎</a><form method="post" action="delete_mood.php" onsubmit="return confirm('Delete this mood entry?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$entry['id'] ?>"><button type="submit" aria-label="Delete mood">×</button></form></div></article><?php endforeach; ?></div><?php endif; ?>
    </section>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
