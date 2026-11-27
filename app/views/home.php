<section class="hero">
  <div>
    <h1>Nails and makeup, booked in a minute.</h1>
    <p>Pick a service, choose who you want, and lock in a time. We confirm by phone.</p>
    <a class="btn" href="index.php?r=book">Book an appointment</a>
  </div>
  <div class="swatches" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
</section>
<h2>Popular services</h2>
<div class="cards">
<?php foreach ($services as $s): ?>
  <article class="card">
    <h3><?= e($s['name']) ?></h3>
    <p class="muted"><?= e(ucfirst($s['category'])) ?>, <?= (int)$s['duration_minutes'] ?> min</p>
    <p class="price"><?= e(money($s['price'])) ?></p>
    <a href="index.php?r=book&amp;service=<?= (int)$s['service_id'] ?>">Book this</a>
  </article>
<?php endforeach; ?>
</div>
