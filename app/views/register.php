<h1>Create an account</h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=register_do" class="form" data-validate novalidate>
  <?= csrf_field() ?>
  <label>Username <input name="username" data-rule="required|username" maxlength="30" value="<?= e($old['username'] ?? '') ?>" autocomplete="username"></label>
  <label>Email <input name="email" type="email" data-rule="required|email" value="<?= e($old['email'] ?? '') ?>" autocomplete="email"></label>
  <label>Password <input name="password" type="password" data-rule="required|password" autocomplete="new-password"></label>
  <label>Confirm password <input name="confirm" type="password" data-rule="required|match:password" autocomplete="new-password"></label>
  <button class="btn">Register</button>
</form>
