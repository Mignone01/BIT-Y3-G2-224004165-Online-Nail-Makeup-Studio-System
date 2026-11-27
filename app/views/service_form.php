<h1><?= !empty($s['service_id']) ? 'Edit service' : 'Add service' ?></h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=service_save" class="form" data-validate novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($s['service_id'] ?? 0) ?>">
  <label>Name <input name="name" data-rule="required|min:2" maxlength="100" value="<?= e($s['name'] ?? '') ?>"></label>
  <label>Category
    <select name="category" data-rule="required">
      <?php foreach (['nail', 'makeup'] as $c): ?><option value="<?= $c ?>" <?= ($s['category'] ?? '') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option><?php endforeach; ?>
    </select></label>
  <label>Price (RWF) <input name="price" type="number" min="0" step="100" data-rule="required|number" value="<?= e($s['price'] ?? '') ?>"></label>
  <label>Duration (minutes) <input name="duration" type="number" min="5" max="480" data-rule="required|number" value="<?= e($s['duration_minutes'] ?? '') ?>"></label>
  <button class="btn">Save service</button> <a href="index.php?r=services">Cancel</a>
</form>
