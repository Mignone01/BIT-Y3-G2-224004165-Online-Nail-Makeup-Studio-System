<h1>Staff</h1>
<?php if (user()['role'] === 'admin'): ?><p><a class="btn" href="index.php?r=staff_form">Add staff member</a></p><?php endif; ?>
<div class="table-wrap"><table>
  <thead><tr><th>Name</th><th>Phone</th><th>Specialization</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($staff as $s): ?>
    <tr><td><?= e($s['full_name']) ?></td><td><?= e($s['phone']) ?></td><td><?= e($s['specialization']) ?></td>
      <td class="row"><?php if (user()['role'] === 'admin'): ?>
        <a href="index.php?r=staff_form&amp;id=<?= (int)$s['staff_id'] ?>">Edit</a>
        <form method="post" action="index.php?r=staff_delete" class="inline" data-confirm="Delete this staff member?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['staff_id'] ?>"><button class="link danger">Delete</button></form>
      <?php endif; ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
