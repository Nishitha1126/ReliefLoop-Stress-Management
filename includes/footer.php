<?php if (!empty($_SESSION['user_id'])): ?>
  </main>
<?php else: ?>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <a class="brand footer-brand" href="index.php">
          <span class="brand-mark"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 35C10 29 6 22 8 14c2-7 8-9 12-4 4-5 10-3 12 4 2 8-2 15-12 21Z"/></svg></span>
          <span>ReliefLoop</span>
        </a>
        <p>Small steps toward calmer, healthier days.</p>
      </div>
      <div><h4>Explore</h4><a href="index.php#about">About</a><a href="index.php#features">Features</a><a href="index.php#tips">Tips</a></div>
      <div><h4>Account</h4><a href="register.php">Create account</a><a href="login.php">Log in</a></div>
    </div>
    <div class="container copyright">© <?= date('Y') ?> ReliefLoop. All rights reserved.</div>
  </footer>
<?php endif; ?>
<script src="js/script.js"></script>
</body>
</html>
