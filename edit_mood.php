<?php
require __DIR__ . '/includes/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('mood.php');
$stmt = $pdo->prepare('SELECT * FROM mood_tracker WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);
$entry = $stmt->fetch();
if (!$entry) redirect('mood.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) $error = 'Your session has expired. Please try again.';
  else {
    $allowed = ['Happy','Sad','Anxious','Stressed','Relaxed','Tired'];
    $mood = trim((string) ($_POST['mood'] ?? ''));
    $notes = trim((string) ($_POST['notes'] ?? ''));
    $entryDate = trim((string) ($_POST['entry_date'] ?? ''));
    if (!in_array($mood, $allowed, true) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $entryDate)) $error = 'Please provide valid mood details.';
    else {
      $update = $pdo->prepare('UPDATE mood_tracker SET mood = ?, notes = ?, entry_date = ? WHERE id = ? AND user_id = ?');
      $update->execute([$mood, $notes !== '' ? $notes : null, $entryDate, $id, $uid]);
      flash('success', 'Your mood entry has been updated.');
      redirect('mood.php');
    }
  }
}
$pageTitle = 'Edit Mood';
require __DIR__ . '/includes/header.php';
$moods = ['Happy'=>'😊','Sad'=>'😔','Anxious'=>'😟','Stressed'=>'😣','Relaxed'=>'😌','Tired'=>'😴'];
?>
<div class="page-shell edit-shell"><header class="page-header"><div><p class="eyebrow">MOOD HISTORY</p><h1>Edit mood entry</h1></div></header>
  <form method="post" class="panel mood-form">
    <?= csrf_field() ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <h2>Select mood</h2><div class="mood-options"><?php foreach ($moods as $name => $icon): ?><label class="mood-option"><input type="radio" name="mood" value="<?= $name ?>" <?= $entry['mood'] === $name ? 'checked' : '' ?> required><span class="mood-face"><?= $icon ?></span><strong><?= $name ?></strong></label><?php endforeach; ?></div>
    <label class="field-label">Date<input type="date" name="entry_date" value="<?= e($entry['entry_date']) ?>" max="<?= date('Y-m-d') ?>" required></label>
    <label class="field-label">Notes<textarea name="notes" maxlength="1000" rows="4"><?= e((string)$entry['notes']) ?></textarea></label>
    <div class="form-actions"><a class="btn btn-ghost" href="mood.php">Cancel</a><button class="btn btn-primary" type="submit">Save Changes</button></div>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
