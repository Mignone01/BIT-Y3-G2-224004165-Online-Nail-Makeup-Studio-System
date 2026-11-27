<h1>Services</h1>
<div class="bar">
  <label class="grow">Search services
    <input id="q" type="search" placeholder="Try gel, bridal or makeup" value="<?= e($_GET['q'] ?? '') ?>" autocomplete="off"></label>
  <?php if (user() && user()['role'] === 'admin'): ?><a class="btn" href="index.php?r=service_form">Add service</a><?php endif; ?>
</div>
<div id="results" class="cards" data-admin="<?= (user() && user()['role'] === 'admin') ? '1' : '0' ?>" data-csrf="<?= e(csrf()) ?>">
<?php foreach ($services as $s): ?>
  <article class="card">
    <h3><?= e($s['name']) ?></h3>
    <p class="muted"><?= e(ucfirst($s['category'])) ?>, <?= (int)$s['duration_minutes'] ?> min</p>
    <p class="price"><?= e(money($s['price'])) ?></p>
    <a href="index.php?r=book&amp;service=<?= (int)$s['service_id'] ?>">Book this</a>
    <?php if (user() && user()['role'] === 'admin'): ?>
      <div class="row">
        <a href="index.php?r=service_form&amp;id=<?= (int)$s['service_id'] ?>">Edit</a>
        <form method="post" action="index.php?r=service_delete" class="inline" data-confirm="Delete this service?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['service_id'] ?>"><button class="link danger">Delete</button></form>
      </div>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$services): ?><p>No services match your search.</p><?php endif; ?>
</div>
