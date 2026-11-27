<h1>Log in</h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=login_do" class="form" data-validate novalidate>
  <?= csrf_field() ?>
  <label>Username or email <input name="login" data-rule="required" autocomplete="username"></label>
  <label>Password <input name="password" type="password" data-rule="required" autocomplete="current-password"></label>
  <button class="btn">Log in</button> <a href="index.php?r=register">Create an account</a>
  <a href="index.php?r=forgot_password">Forgot password?</a>
</form>
