<?php $u = user(); $msg = flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gloria Nails &amp; Makeup Studio</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/app.js" defer></script>
</head>
<body>
<header class="top">
  <a class="brand" href="index.php">Gloria Nails &amp; Makeup Studio</a>
  <button class="menu-btn" aria-label="Menu" aria-expanded="false">Menu</button>
  <nav id="nav">
    <a href="index.php?r=services">Services</a>
    <a href="index.php?r=book">Book</a>
    <?php if ($u && in_array($u['role'], ['admin', 'staff'])): ?>
      <a href="index.php?r=appointments">Appointments</a>
      <a href="index.php?r=staff">Staff</a>
    <?php endif; ?>
    <?php if ($u && $u['role'] === 'client'): ?><a href="index.php?r=my_appointments">My appointments</a><?php endif; ?>
    <?php if ($u && $u['role'] === 'admin'): ?><a href="index.php?r=users">Users</a><?php endif; ?>
    <?php if ($u): ?>
      <form method="post" action="index.php?r=logout" class="inline"><?= csrf_field() ?>
        <button class="link"><?= e($u['username']) ?> (log out)</button></form>
    <?php else: ?>
      <a href="index.php?r=login">Log in</a><a class="pill" href="index.php?r=register">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main>
  <?php if ($msg): ?><p class="flash" role="status"><?= e($msg) ?></p><?php endif; ?>
  <?php include $content; ?>
</main>
<footer>Gloria Nails &amp; Makeup Studio, Kigali.</footer>
</body>
</html>
