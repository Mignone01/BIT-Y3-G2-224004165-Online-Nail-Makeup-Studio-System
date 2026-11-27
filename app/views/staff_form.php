<h1><?= !empty($s['staff_id']) ? 'Edit staff member' : 'Add staff member' ?></h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=staff_save" class="form" data-validate novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($s['staff_id'] ?? 0) ?>">
  <label>Full name <input name="full_name" data-rule="required|min:2" maxlength="100" value="<?= e($s['full_name'] ?? '') ?>"></label>
  <label>Phone <input name="phone" type="tel" data-rule="required|phone" placeholder="+250788000000" value="<?= e($s['phone'] ?? '') ?>"></label>
  <label>Specialization <input name="specialization" data-rule="required" maxlength="100" value="<?= e($s['specialization'] ?? '') ?>"></label>
  <button class="btn">Save staff member</button> <a href="index.php?r=staff">Cancel</a>
</form>
