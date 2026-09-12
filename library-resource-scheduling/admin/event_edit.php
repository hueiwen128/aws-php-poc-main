<?php
require '../config.php';
require '../auth.php';
require '../helpers.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';
$uploadDir = __DIR__ . '/../uploads';

$stmt = $conn->prepare('SELECT * FROM events WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$resource = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$resource) {
    die('Resource not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resource_name = trim($_POST['resource_name']);
    $resource_date = $_POST['resource_date'];
    $location      = trim($_POST['location']);
    $booking_rate  = (float)$_POST['booking_rate'];
    $total_tickets = (int)($_POST['total_tickets'] ?? 0);

    [$newImageUrl, $uploadError] = handle_image_upload($_FILES['image'] ?? null, $uploadDir, 'resource');
    $image_url = $newImageUrl ?? $resource['image_url'];

    if ($resource['has_seating']) {
        $total_tickets = (int)$resource['total_tickets'];
    }

    if ($resource_name === '' || $resource_date === '' || $location === '' || $total_tickets < $resource['tickets_sold']) {
        $error = 'All fields are required and capacity cannot be less than existing bookings (' . (int)$resource['tickets_sold'] . ').';
        $resource = array_merge($resource, ['event_name' => $resource_name, 'event_date' => $resource_date, 'venue' => $location, 'ticket_price' => $booking_rate, 'total_tickets' => $total_tickets, 'image_url' => $image_url]);
    } elseif ($resource_date < date('Y-m-d')) {
        $error = 'Resource date cannot be in the past.';
        $resource = array_merge($resource, ['event_name' => $resource_name, 'event_date' => $resource_date, 'venue' => $location, 'ticket_price' => $booking_rate, 'total_tickets' => $total_tickets, 'image_url' => $image_url]);
    } elseif ($uploadError) {
        $error = $uploadError;
    } else {
        if ($newImageUrl) {
            delete_image_file($resource['image_url'], $uploadDir);
        }

        $stmt = $conn->prepare('UPDATE events SET event_name=?, event_date=?, venue=?, ticket_price=?, total_tickets=?, image_url=? WHERE id=?');
        $stmt->bind_param('sssdisi', $resource_name, $resource_date, $location, $booking_rate, $total_tickets, $image_url, $id);
        $stmt->execute();
        $stmt->close();
        header('Location: events.php');
        exit;
    }
}

$pageTitle = 'Edit Resource';
require 'partials/header.php';
?>
<div class="form-card">
<h1>Edit Resource</h1>
<?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= (int)$resource['id'] ?>">
<label>Resource Name <input type="text" name="resource_name" value="<?= htmlspecialchars($resource['event_name']) ?>" required></label>
<label>Date <input type="date" name="resource_date" value="<?= htmlspecialchars($resource['event_date']) ?>" min="<?= date('Y-m-d') ?>" required></label>
<label>Location <input type="text" name="location" value="<?= htmlspecialchars($resource['venue']) ?>" required></label>
<label>Booking Rate (RM) <input type="number" name="booking_rate" step="0.01" min="0" value="<?= htmlspecialchars($resource['ticket_price']) ?>" required></label>
<?php if ($resource['has_seating']): ?>
<label>Seat Map <input type="text" value="<?= (int)$resource['seat_rows'] ?> rows &times; <?= (int)$resource['seats_per_row'] ?> seats = <?= (int)$resource['total_tickets'] ?> total" disabled></label>
<p class="form-hint">This resource uses assigned seating. The seat map cannot be changed after creation.</p>
<?php else: ?>
<label>Total Slots <input type="number" name="total_tickets" min="1" value="<?= (int)$resource['total_tickets'] ?>" required></label>
<?php endif; ?>
<label>Current Photo
<img class="table-thumb" style="width:96px;height:96px;" src="<?= htmlspecialchars(entity_image_url($resource)) ?>" alt="<?= htmlspecialchars($resource['event_name']) ?>">
</label>
<label>Replace Photo <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp"></label>
<p>Slots already booked: <?= (int)$resource['tickets_sold'] ?></p>
<button type="submit">Update Resource</button>
</form>
<p><a class="btn btn-secondary btn-small" href="events.php">Back to events</a></p>
</div>
<?php require 'partials/footer.php'; ?>
