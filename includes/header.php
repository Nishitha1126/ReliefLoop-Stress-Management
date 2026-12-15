<?php
require_once __DIR__ . '/functions.php';
$loggedIn = !empty($_SESSION['user_id']);
$pageTitle = $pageTitle ?? 'ReliefLoop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | ReliefLoop</title>
  <meta name="description" content="ReliefLoop stress management and wellbeing platform">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Nunito:wght@700;800&display=display" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= $loggedIn ? 'app-body' : '' ?>">
<?php if ($loggedIn): ?>
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php" aria-label="ReliefLoop dashboard">
      <span class="brand-mark"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 35C10 29 6 22 8 14c2-7 8-9 12-4 4-5 10-3 12 4 2 8-2 15-12 21Z"/><path d="M20 31V17m0 7c-4-4-7-5-10-4m10 1c4-4 7-5 10-4" fill="none"/></svg></span>
      <span>ReliefLoop</span>
    </a>
    <nav class="side-nav">
      <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>"><span>◫</span> Dashboard</a>
      <a href="stress_test.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['stress_test.php','result.php'], true) ? 'active' : '' ?>"><span>♡</span> Stress Assessment</a>
      <a href="mood.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['mood.php','edit_mood.php'], true) ? 'active' : '' ?>"><span>☻</span> Mood Tracker</a>
      <a href="activities.php" class="<?= basename($_SERVER['PHP_SELF']) === 'activities.php' ? 'active' : '' ?>"><span>◉</span> Relief Activities</a>
      <a href="progress.php" class="<?= basename($_SERVER['PHP_SELF']) === 'progress.php' ? 'active' : '' ?>"><span>⌁</span> My Progress</a>
    </nav>
    <a class="side-logout" href="logout.php"><span>↪</span> Logout</a>
  </aside>
  <main class="app-main">
    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation">☰</button>
<?php else: ?>
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="index.php">
        <span class="brand-mark"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 35C10 29 6 22 8 14c2-7 8-9 12-4 4-5 10-3 12 4 2 8-2 15-12 21Z"/><path d="M20 31V17m0 7c-4-4-7-5-10-4m10 1c4-4 7-5 10-4" fill="none"/></svg></span>
        <span>ReliefLoop</span>
      </a>
      <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle menu">☰</button>
      <nav class="top-nav" id="topNav">
        <a href="index.php#about">About</a>
        <a href="index.php#features">Features</a>
        <a href="index.php#tips">Wellness Tips</a>
        <a class="btn btn-ghost" href="login.php">Log in</a>
        <a class="btn btn-primary" href="register.php">Get Started</a>
      </nav>
    </div>
  </header>
<?php endif; ?>
