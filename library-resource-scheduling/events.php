<?php
require 'config.php';
require 'auth.php';
require 'helpers.php';

$resources = $conn->query('SELECT *, (total_tickets - tickets_sold) AS remaining FROM events ORDER BY event_date')->fetch_all(MYSQLI_ASSOC);

$totalResources = count($resources);
$totalRemaining = array_sum(array_column($resources, 'remaining'));

$pageTitle = 'Library Resources';
require 'partials/header.php';
?>
<div class="page-header">
<h1>Library Resources</h1>
<p>Every scheduled resource, with live booking availability.</p>
</div>

<section>
<div class="card-grid">
<div class="card"><h3><?= (int)$totalResources ?></h3><p>Listed resources</p></div>
<div class="card"><h3><?= (int)$totalRemaining ?></h3><p>Booking slots available</p></div>
</div>
</section>

<?php foreach ($resources as $e): ?>
<section>
<div class="card" style="max-width:720px;">
<img class="card-thumb" src="<?= htmlspecialchars(entity_image_url($e)) ?>" alt="<?= htmlspecialchars($e['event_name']) ?>" loading="lazy">
<span class="badge badge-accent"><?= htmlspecialchars(date('d M Y', strtotime($e['event_date']))) ?></span>
<h3><?= htmlspecialchars($e['event_name']) ?></h3>
<p>&#128205; <?= htmlspecialchars($e['venue']) ?></p>
<p>RM<?= number_format($e['ticket_price'], 2) ?> per booking &middot; <?= (int)$e['remaining'] ?> / <?= (int)$e['total_tickets'] ?> slots remaining</p>
<?php if (current_user_id()): ?>
<a class="btn" href="create.php?bookingId=<?= (int)$e['id'] ?>">Reserve Resource</a>
<?php else: ?>
<a class="btn" href="login.php">Login to Reserve</a>
<?php endif; ?>
</div>
</section>
<?php endforeach; ?>
<?php require 'partials/footer.php'; ?>
