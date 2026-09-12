<?php
require 'config.php';
require 'auth.php';
require_login();

$error = '';
$selectedBooking = (int)($_GET['bookingId'] ?? 0);

if ($selectedBooking) {
    $stmt = $conn->prepare('SELECT has_seating FROM events WHERE id = ?');
    $stmt->bind_param('i', $selectedBooking);
    $stmt->execute();
    $selected = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($selected && $selected['has_seating']) {
        header('Location: seat_select.php?bookingId=' . $selectedBooking);
        exit;
    }
}

$resources = $conn->query('SELECT *, (total_tickets - tickets_sold) AS remaining FROM events WHERE has_seating = 0 ORDER BY event_date');

$pageTitle = 'Reserve Resource';
require 'partials/header.php';
?>
<div class="form-card">
<h1>Reserve a Resource</h1>
<?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="payment.php">
<label>Resource
<select name="bookingId" required>
<?php while ($e = $resources->fetch_assoc()): ?>
<?php $soldOut = $e['remaining'] <= 0; ?>
<option value="<?= (int)$e['id'] ?>" <?= $e['id'] == $selectedBooking ? 'selected' : '' ?> <?= $soldOut ? 'disabled' : '' ?>><?= htmlspecialchars($e['event_name']) ?> - RM<?= number_format($e['ticket_price'], 2) ?> (<?= $soldOut ? 'Unavailable' : (int)$e['remaining'] . ' available' ?>)</option>
<?php endwhile; ?>
</select>
</label>
<label>Quantity <input type="number" name="quantity" min="1" value="1" required></label>
<button type="submit">Continue to Payment</button>
</form>
<p><a class="btn btn-secondary btn-small" href="index.php">Back to home</a></p>
</div>
<?php require 'partials/footer.php'; ?>
