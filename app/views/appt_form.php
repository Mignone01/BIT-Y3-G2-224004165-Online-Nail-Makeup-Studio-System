<h1>Edit appointment</h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=appt_update" class="form" data-validate novalidate>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['appointment_id'] ?>">
  <label>Client name <input name="client_name" data-rule="required|min:2" value="<?= e($a['client_name']) ?>"></label>
  <label>Phone <input name="client_phone" type="tel" data-rule="required|phone" value="<?= e($a['client_phone']) ?>"></label>
  <label>Service <select name="service_id" data-rule="required">
    <?php foreach ($services as $s): ?><option value="<?= (int)$s['service_id'] ?>" <?= (int)$a['service_id'] === (int)$s['service_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
  <label>Staff <select name="staff_id" data-rule="required">
    <?php foreach ($staff as $s): ?><option value="<?= (int)$s['staff_id'] ?>" <?= (int)$a['staff_id'] === (int)$s['staff_id'] ? 'selected' : '' ?>><?= e($s['full_name']) ?></option><?php endforeach; ?></select></label>
  <label>Date and time <input name="time" type="datetime-local" data-rule="required" value="<?= e($a['time']) ?>"></label>
  <label>Status <select name="status">
    <?php foreach (STATUSES as $st): ?><option value="<?= $st ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option><?php endforeach; ?></select></label>
  <button class="btn">Save appointment</button> <a href="index.php?r=appointments">Cancel</a>
</form>
