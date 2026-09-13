<?php
require '../config.php';
require '../auth.php';
require_admin();
/** @var mysqli $conn */

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
if ($id > 0 && in_array($status, ['pending', 'confirmed', 'done'], true)) {
    $stmt = $conn->prepare('UPDATE bookings SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: bookings.php');
exit;
