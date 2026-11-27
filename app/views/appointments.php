<h1>Appointments</h1>
<div class="table-wrap"><table>
  <thead><tr><th>When</th><th>Client</th><th>Service</th><th>Staff</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $a): ?>
    <tr><td><?= e(date('d M Y, H:i', strtotime($a['appointment_time']))) ?></td>
      <td><?= e($a['client_name']) ?><br><span class="muted"><?= e($a['client_phone']) ?></span>
        <?php if (!empty($a['account_username'])): ?><br><span class="muted">Account: <?= e($a['account_username']) ?> (<?= e($a['account_email']) ?>)</span>
        <?php else: ?><br><span class="muted">No linked account (existing booking)</span><?php endif; ?></td>
      <td><?= e($a['service_name']) ?><br><span class="muted"><?= e(money($a['price'])) ?></span></td>
      <td><?= e($a['staff_name']) ?></td>
      <td><form method="post" action="index.php?r=appt_status" class="status-form">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['appointment_id'] ?>">
        <label class="sr-only" for="status-<?= (int)$a['appointment_id'] ?>">Status for <?= e($a['client_name']) ?></label>
        <select id="status-<?= (int)$a['appointment_id'] ?>" name="status" class="status-select s-<?= e($a['status']) ?>" onchange="this.form.submit()">
          <?php foreach (['pending', 'confirmed', 'completed'] as $st): ?>
            <option value="<?= $st ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
          <?php if ($a['status'] === 'cancelled'): ?><option value="cancelled" selected>Cancelled</option><?php endif; ?>
        </select>
      </form></td>
      <td class="row"><a href="index.php?r=appt_edit&amp;id=<?= (int)$a['appointment_id'] ?>">Edit</a>
        <form method="post" action="index.php?r=appt_delete" class="inline" data-confirm="Delete this appointment?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['appointment_id'] ?>"><button class="link danger">Delete</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6">No appointments yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
