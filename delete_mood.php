<?php
require __DIR__ . '/includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) redirect('mood.php');
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
  $stmt = $pdo->prepare('DELETE FROM mood_tracker WHERE id = ? AND user_id = ?');
  $stmt->execute([$id, (int)$_SESSION['user_id']]);
  if ($stmt->rowCount()) flash('success', 'Mood entry deleted.');
  else flash('error', 'The mood entry could not be found.');
}
redirect('mood.php');
