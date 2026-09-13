<?php
require '../config.php';
require '../auth.php';
require '../helpers.php';
require_admin();
/** @var mysqli $conn */

$stats = $conn->query("SELECT COUNT(*) AS bookings, COALESCE(SUM(r.hourly_rate), 0) AS revenue, SUM(b.booking_date = CURDATE()) AS today FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.status IN ('pending', 'confirmed', 'done')")->fetch_assoc();
$busiest = $conn->query("SELECT r.room_name, COUNT(*) AS total FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.status IN ('pending', 'confirmed', 'done') GROUP BY r.id ORDER BY total DESC LIMIT 1")->fetch_assoc();
$trend = $conn->query("SELECT DATE_FORMAT(booking_date, '%b %d') AS label, COUNT(*) AS total FROM bookings WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY booking_date ORDER BY booking_date")->fetch_all(MYSQLI_ASSOC);
$resources = $conn->query("SELECT r.room_name, COUNT(b.id) AS total FROM rooms r LEFT JOIN bookings b ON b.room_id = r.id AND b.status IN ('pending', 'confirmed', 'done') GROUP BY r.id ORDER BY total DESC")->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Admin Dashboard';
require 'partials/header.php';
?>
<h1>Admin Dashboard</h1>
<p class="page-intro">Booking activity and resource demand at a glance.</p>
<div class="stats-grid">
<div class="stat-card"><span>Total bookings</span><strong><?= (int)$stats['bookings'] ?></strong></div>
<div class="stat-card"><span>Booking revenue</span><strong>RM <?= number_format((float)$stats['revenue'], 2) ?></strong></div>
<div class="stat-card"><span>Busiest resource</span><strong><?= htmlspecialchars($busiest['room_name'] ?? 'No data') ?></strong></div>
<div class="stat-card"><span>Bookings today</span><strong><?= (int)($stats['today'] ?? 0) ?></strong></div>
</div>
<div class="dashboard-grid">
<section class="dashboard-panel"><h2>Bookings over time</h2><div class="bar-chart">
<?php $max = max(1, ...array_column($trend, 'total')); foreach ($trend as $point): ?><div class="bar-item"><div class="bar" style="height:<?= (int)(($point['total'] / $max) * 140) ?>px"><span><?= (int)$point['total'] ?></span></div><small><?= htmlspecialchars($point['label']) ?></small></div><?php endforeach; ?>
</div></section>
<section class="dashboard-panel"><h2>Bookings by resource</h2><?php foreach ($resources as $resource): ?><div class="resource-meter"><div><span><?= htmlspecialchars($resource['room_name']) ?></span><strong><?= (int)$resource['total'] ?></strong></div><progress max="<?= max(1, (int)($resources[0]['total'] ?? 1)) ?>" value="<?= (int)$resource['total'] ?>"></progress></div><?php endforeach; ?></section>
</div>
<p><a class="btn" href="bookings.php">Review booking statuses</a> <a class="btn btn-secondary" href="chat.php">Open support chat</a></p>
<?php require 'partials/footer.php'; ?>
