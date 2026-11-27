<h1>Choose a new password</h1>
<?php include __DIR__ . '/_errors.php'; ?>
<?php if ($valid): ?>
  <form method="post" action="index.php?r=reset_password_save" class="form" data-validate novalidate>
    <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
    <label>New password <input name="password" type="password" data-rule="required|password" autocomplete="new-password"></label>
    <label>Confirm new password <input name="confirm" type="password" data-rule="required|match:password" autocomplete="new-password"></label>
    <button class="btn">Change password</button>
  </form>
<?php else: ?>
  <p>This reset link is invalid or has expired. Request a new one from the login page.</p>
  <a href="index.php?r=forgot_password">Request another reset link</a>
<?php endif; ?>
