<h1>Book an appointment</h1>
<?php include __DIR__ . '/_errors.php'; ?>
<form method="post" action="index.php?r=book_save" class="form" data-validate novalidate id="booking-form">
  <?= csrf_field() ?>
  <label>Your name <input name="client_name" data-rule="required|min:2" maxlength="100" value="<?= e($old['client_name'] ?? '') ?>"></label>
  <label>Phone <input name="client_phone" type="tel" data-rule="required|phone" placeholder="+250788000000" value="<?= e($old['client_phone'] ?? '') ?>"></label>
  <label>Service
    <select name="service_id" data-rule="required" id="booking-service"><option value="">Choose a service</option>
      <?php foreach ($services as $s): ?><option value="<?= (int)$s['service_id'] ?>" <?= (string)($old['service_id'] ?? '') === (string)$s['service_id'] ? 'selected' : '' ?>><?= e($s['name']) ?> (<?= e(money($s['price'])) ?>)</option><?php endforeach; ?>
    </select></label>
  <label>Staff member
    <select name="staff_id" data-rule="required" id="booking-staff"><option value="">Choose staff</option>
      <?php foreach ($staff as $s): ?><option value="<?= (int)$s['staff_id'] ?>" <?= (string)($old['staff_id'] ?? '') === (string)$s['staff_id'] ? 'selected' : '' ?>><?= e($s['full_name']) ?>, <?= e($s['specialization']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Date and time <input name="time" type="datetime-local" step="60" data-rule="required|future" id="booking-time" value="<?= e($old['time'] ?? '') ?>"></label>
  <div class="availability" id="availability" role="status" aria-live="polite">Choose a service, staff member, and day to check availability.</div>
  <div class="available-times" id="available-times" aria-label="Available appointment times"></div>
  <button class="btn">Request booking</button>
</form>
