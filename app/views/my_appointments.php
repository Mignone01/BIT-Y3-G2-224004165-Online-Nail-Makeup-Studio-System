<h1>My appointments</h1>
<?php if (!$rows): ?>
  <p>You have no appointments yet. Once you book, you can check its status here.</p>
  <a class="btn" href="index.php?r=book">Book an appointment</a>
<?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Date and time</th><th>Service</th><th>Staff member</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $a): ?>
      <tr>
        <td><?= e(date('d M Y, H:i', strtotime($a['appointment_time']))) ?></td>
        <td><?= e($a['service_name']) ?><br><span class="muted"><?= e(money($a['price'])) ?></span></td>
        <td><?= e($a['staff_name']) ?></td>
        <td><span class="status s-<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
