<h1>Forgot password?</h1>
<p>Enter the email address on your account. If it matches, we’ll send you a one-time password reset link.</p>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=forgot_password_send" class="form" data-validate novalidate>
  <?= csrf_field() ?>
  <label>Email address <input name="email" type="email" data-rule="required|email" maxlength="120" autocomplete="email"></label>
  <button class="btn">Send reset link</button>
  <a href="index.php?r=login">Back to log in</a>
</form>
