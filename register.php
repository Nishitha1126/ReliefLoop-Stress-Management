<?php
require __DIR__ . '/includes/auth.php';
require_guest();
$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) $errors[] = 'Your session has expired. Please try again.';
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if ($name === '' || mb_strlen($name) < 2) $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!hash_equals($password, $confirm)) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $insert = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Registration successful. Please log in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
  <div class="auth-card">
    <a class="brand auth-brand" href="index.php"><span class="brand-mark"><svg viewBox="0 0 40 40"><path d="M20 35C10 29 6 22 8 14c2-7 8-9 12-4 4-5 10-3 12 4 2 8-2 15-12 21Z"/></svg></span><span>ReliefLoop</span></a>
    <h1>Create your account</h1><p class="auth-lead">Start your personal wellbeing journey.</p>
    <?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post" class="auth-form">
      <?= csrf_field() ?>
      <label>Full name<input type="text" name="name" value="<?= e($name) ?>" autocomplete="name" required></label>
      <label>Email address<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label>
      <label>Password<input type="password" name="password" minlength="8" autocomplete="new-password" required><small>At least 8 characters</small></label>
      <label>Confirm password<input type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></label>
      <button class="btn btn-primary btn-full" type="submit">Create Account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
