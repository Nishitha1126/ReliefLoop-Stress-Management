<?php
require __DIR__ . '/includes/auth.php';
require_guest();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Your session has expired. Please try again.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            redirect('dashboard.php');
        }
        $error = 'Invalid email or password.';
    }
}
$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-page">
  <div class="auth-card">
    <a class="brand auth-brand" href="index.php"><span class="brand-mark"><svg viewBox="0 0 40 40"><path d="M20 35C10 29 6 22 8 14c2-7 8-9 12-4 4-5 10-3 12 4 2 8-2 15-12 21Z"/></svg></span><span>ReliefLoop</span></a>
    <h1>Welcome back</h1><p class="auth-lead">Your calm space is ready for you.</p>
    <?php $success = flash('success'); if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="auth-form">
      <?= csrf_field() ?>
      <label>Email address<input type="email" name="email" autocomplete="email" required></label>
      <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
      <button class="btn btn-primary btn-full" type="submit">Log In</button>
    </form>
    <p class="auth-switch">New to ReliefLoop? <a href="register.php">Create an account</a></p>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
