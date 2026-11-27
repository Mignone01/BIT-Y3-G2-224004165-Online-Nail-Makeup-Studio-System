<h1>Users</h1>
<div class="table-wrap"><table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
  <tbody><?php foreach ($users as $x): ?>
    <tr><td><?= e($x['username']) ?></td><td><?= e($x['email']) ?></td><td><?= e($x['role']) ?></td><td><?= e($x['created_at']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div>
